/* Usage: node tools/check-subpages.js http://127.0.0.1:8787 [routes.csv] */
'use strict';

const fs = require('fs');
const http = require('http');
const https = require('https');
const routes = require('../wp-content/plugins/dichvustarlink-core/data/routes.json');

const site = new URL(process.argv[2] || 'http://127.0.0.1:8787');
const output = process.argv[3] || 'routes.csv';

function siteUrl(path) {
    return new URL(site.pathname.replace(/\/$/, '') + path, site.origin);
}

function get(url) {
    return new Promise((resolve, reject) => {
        const request = (url.protocol === 'https:' ? https : http).get(url, response => {
            response.setEncoding('utf8');
            let html = '';
            response.on('data', chunk => { html += chunk; });
            response.on('end', () => resolve({ status: response.statusCode, html }));
            response.on('error', reject);
        });
        request.setTimeout(12000, () => request.destroy(new Error('Request timeout')));
        request.on('error', reject);
    });
}

function attribute(markup, name) {
    const pattern = new RegExp('(?:^|\\s)' + name + '\\s*=\\s*["\\x27]([^"\\x27]*)["\\x27]', 'i');
    return (markup.match(pattern) || [])[1] || '';
}

function expectedClass(route) {
    return {
        page: 'page', dvsl_area: 'single-dvsl_area', dvsl_plan: 'single-dvsl_plan',
        dvsl_provider: 'tax-dvsl_provider', dvsl_plan_type: 'tax-dvsl_plan_type',
        archive: 'post-type-archive-dvsl_plan', category: 'category', post: 'single-post',
    }[route.type];
}

async function check(route) {
    const url = siteUrl(route.path);
    const errors = [];
    try {
        const { status, html } = await get(url);
        const h1 = [...html.matchAll(/<h1\b[^>]*>([\s\S]*?)<\/h1>/gi)].map(match => match[1].replace(/<[^>]*>/g, '').trim());
        const links = html.match(/<link\b[^>]*>/gi) || [];
        const canonical = links.filter(link => attribute(link, 'rel') === 'canonical').map(link => attribute(link, 'href'));
        const body = attribute((html.match(/<body\b[^>]*>/i) || [])[0] || '', 'class').split(/\s+/);
        const anchors = html.match(/<a\b[^>]*>/gi) || [];
        const hrefs = anchors.map(anchor => attribute(anchor, 'href')).filter(Boolean).map(href => {
            try { return new URL(href.replace(/&amp;/g, '&'), url); } catch { return null; }
        }).filter(Boolean);
        if (status !== 200) errors.push('HTTP ' + status);
        if (h1.length !== 1 || !h1[0]) errors.push('Expected one H1');
        if (canonical.length !== 1 || canonical[0] !== url.href) errors.push('Canonical differs from route');
        if (!body.includes(expectedClass(route)) || body.includes('home') || body.includes('error404')) errors.push('Incorrect page type');
        if (hrefs.some(href => ['lapnet.vn','www.lapnet.vn'].includes(href.hostname))) errors.push('External reference hyperlink');
        return { route, url, status, h1, canonical, hrefs, errors };
    } catch (error) {
        return { route, url, status: '', h1: [], canonical: [], hrefs: [], errors: [error.message] };
    }
}

function csv(value) {
    return '"' + String(value).replace(/"/g, '""') + '"';
}

async function run() {
    const results = [];
    // Keep the load low enough for a single-worker PHP development server.
    for (const route of routes) results.push(await check(route));
    const inbound = new Set();
    const known = new Map(results.map(result => [result.url.pathname, result.status === 200]));
    const additionalChecks = new Map();
    for (const result of results) {
        for (const link of result.hrefs) {
            if (link.origin !== site.origin || link.pathname === result.url.pathname) continue;
            inbound.add(link.pathname);
            if (link.pathname.startsWith(siteUrl('/wp-admin/').pathname)) continue;
            if (known.has(link.pathname)) {
                if (!known.get(link.pathname)) result.errors.push('Broken link: ' + link.pathname);
                continue;
            }
            if (!additionalChecks.has(link.pathname)) {
                try {
                    const response = await get(new URL(link.pathname, site.origin));
                    additionalChecks.set(link.pathname, response.status);
                } catch {
                    additionalChecks.set(link.pathname, 0);
                }
            }
            if (additionalChecks.get(link.pathname) >= 400 || additionalChecks.get(link.pathname) === 0) {
                result.errors.push('Broken link: ' + link.pathname);
            }
        }
    }
    const rows = [['ID', 'Nguồn', 'Đích', 'Template', 'HTTP', 'H1', 'Canonical', 'Kiểm thử URL', 'Đối chiếu ảnh', 'Lỗi']];
    for (const result of results) {
        const {route,url,status,h1,canonical,errors} = result;
        rows.push([route.id, route.source, url.href, route.template, status, h1.join(' | '), canonical.join(' | '),
            errors.length ? 'Lỗi' : 'Đạt', 'Không đối chiếu pixel với LapNet', errors.join(' | ')]);
        if (errors.length) console.error(route.id + ' ' + route.path + ': ' + errors.join('; '));
    }
    fs.writeFileSync(output, '\ufeff' + rows.map(row => row.map(csv).join(',')).join('\r\n') + '\r\n');
    const failures = results.filter(row => row.errors.length).length;
    const unlinked = results.filter(row => !inbound.has(row.url.pathname)).map(row => row.route.path);
    console.log(JSON.stringify({passed: results.length - failures, failures, extraLinkTargets: additionalChecks.size, unlinkedWithoutPagination: unlinked, output}, null, 2));
    if (failures) process.exitCode = 1;
}

run().catch(error => { console.error(error); process.exitCode = 1; });
