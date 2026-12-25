<script>
window.HR_REPORT_TEMPLATES = {
    badgeClass(v) {
        const s = String(v || '').toUpperCase();
        if (['PASSED', 'NORMAL', 'APPROVED', 'OPTIMAL', 'ON TRACK'].includes(s)) return 'ok';
        if (s === 'GOOD') return 'info';
        if (s === 'BRONZE') return 'warn';
        if (['WATCH', 'RISK', 'AT-RISK', 'DEDUCTED', 'ACTION NEEDED'].includes(s)) return 'bad';
        return 'info';
    },

    renderLegend(snap) {
        if (!Array.isArray(snap?.legend) || !snap.legend.length) return '';
        return `
            <div style="margin: 4px 0 8px; padding: 4px 8px; border: 1px solid #cbd5e1; border-left: 3px solid #0f172a; border-radius: 5px; background: #f8fafc;">
                <div style="font-size: 7px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #475569; margin-bottom: 3px;">
                    Status Indicator Guide
                </div>
                <div style="display: grid; grid-template-columns: repeat(${Math.min(snap.legend.length, 4)}, 1fr); gap: 6px;">
                    ${snap.legend.map(l => `
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 4px; padding: 3px 6px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1px;">
                                <span style="display: inline-block; padding: 1px 5px; border-radius: 999px; font-size: 7px; font-weight: 700; background: ${esc(l.bg || '#e2e8f0')}; color: ${esc(l.color || '#334155')};">${esc(l.badge || l.label)}</span>
                                <span style="font-size: 7px; font-weight: 700; color: #0f172a;">${esc(l.rule)}</span>
                            </div>
                            <div style="font-size: 6.5px; color: #64748b; line-height: 1.2;">${esc(l.desc)}</div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
    },

    renderHeader(item, logoUrl, eyebrow, metaRows, compact = false) {
        return `
            <header class="p-doc-header" style="${compact ? 'margin-bottom:8px; padding-bottom:6px;' : ''}">
                <div class="p-brand-wrap">
                    <img src="${esc(logoUrl)}" alt="Infinite Loop Media Sdn Bhd Logo" class="p-logo" style="${compact ? 'width:40px;' : ''}">
                    <div>
                        <div class="p-eyebrow">${eyebrow}</div>
                        <h1 class="p-doc-title" style="${compact ? 'font-size:13px;' : ''}">${esc(String(item.typeName || 'HR REPORT').toUpperCase())}</h1>
                        <p class="p-doc-sub">Department: <strong>${esc(item.deptLabel || item.dept)}</strong> &bull; Period: <strong>${esc(item.quarter)}</strong></p>
                    </div>
                </div>
                <div class="p-meta-box">
                    ${metaRows.map(m => `<div><span>${m.label}</span><strong>${m.value}</strong></div>`).join('')}
                </div>
            </header>
        `;
    },

    renderFooter(pageNum, totalPages, label) {
        return `
            <footer class="p-doc-footer">
                <div><strong>Page ${pageNum} of ${totalPages}</strong> &bull; ${label} &bull; Confidential HR Record</div>
                <div>Infinite Loop Media Sdn Bhd &bull; E-KPI System</div>
            </footer>
        `;
    },

    renderSignatures() {
        return `
            <div class="p-sig-grid" style="margin-top: 12px;">
                <div class="p-sig-box">
                    <div class="p-sig-title" style="margin-bottom: 28px;">Prepared By (Human Resources):</div>
                    <div class="p-sig-line"><strong>Human Resources Department</strong><span>Authorized HR Representative &bull; Date: ________________</span></div>
                </div>
                <div class="p-sig-box">
                    <div class="p-sig-title" style="margin-bottom: 28px;">Verified &amp; Approved By (Management):</div>
                    <div class="p-sig-line"><strong>Management</strong><span>Infinite Loop Media Sdn Bhd &bull; Date: ________________</span></div>
                </div>
            </div>
        `;
    },

    paginateRows(rows, firstPageSize = 12, nextPageSize = 18) {
        if (!rows.length) return [[]];
        const pages = [];
        pages.push(rows.slice(0, firstPageSize));
        let idx = firstPageSize;
        while (idx < rows.length) {
            pages.push(rows.slice(idx, idx + nextPageSize));
            idx += nextPageSize;
        }
        return pages;
    },

    // 1. EMPLOYEE INDIVIDUAL KPI EVALUATION AUDIT
    individual_audit(item, snap, logoUrl) {
        const rows = Array.isArray(snap.rows) ? snap.rows : [];
        const headers = Array.isArray(snap.headers) ? snap.headers : [];
        const statusIdx = headers.findIndex(h => String(h).toLowerCase() === 'status');

        let passedCount = 0, watchRiskCount = 0;
        rows.forEach(r => {
            const st = statusIdx >= 0 ? String(r[statusIdx] || '').toUpperCase() : '';
            if (['PASSED', 'GOOD', 'OPTIMAL', 'ON TRACK'].includes(st)) passedCount++;
            if (['WATCH', 'RISK', 'AT-RISK', 'ACTION NEEDED'].includes(st)) watchRiskCount++;
        });

        const legendHtml = this.renderLegend(snap);
        const pages = this.paginateRows(rows, legendHtml ? 9 : 11, 18);
        let runningIdx = 0;

        return pages.map((pageRows, pIdx) => {
            const isFirst = pIdx === 0;
            const isLast = pIdx === pages.length - 1;
            const tableRows = pageRows.length
                ? pageRows.map(r => {
                    runningIdx++;
                    return `
                        <tr>
                            <td class="col-nowrap" style="color:#64748b;">${runningIdx}</td>
                            <td class="col-dept" style="white-space:normal; word-break:break-word;">${esc(r[0])}</td>
                            <td class="col-nowrap" style="white-space:normal;">${esc(r[1])}</td>
                            <td class="col-nowrap">${esc(r[2])}</td>
                            <td class="col-nowrap"><strong>${esc(r[3])}</strong></td>
                            <td class="col-nowrap">${esc(r[4])}</td>
                            <td class="col-nowrap"><span class="p-badge ${this.badgeClass(r[5])}">${esc(r[5])}</span></td>
                        </tr>
                    `;
                }).join('')
                : `<tr><td colspan="7" class="col-nowrap">No employee evaluation records available.</td></tr>`;

            return `
                <div class="print-page" style="${isFirst ? '' : 'page-break-before: always; break-before: page;'}">
                    ${this.renderHeader(item, logoUrl, 'INFINITE LOOP MEDIA SDN BHD &bull; E-KPI SYSTEM', [
                        { label: 'Period', value: esc(item.quarter) },
                        { label: 'Total Employees', value: rows.length },
                        { label: 'Generated On', value: fmtDate(item.createdAt) }
                    ], !isFirst)}

                    ${isFirst ? `
                        <h3 class="p-sec-heading">1. Executive Summary &amp; Audit Scope</h3>
                        <div class="p-summary-note">
                            Official individual KPI evaluation audit for <strong>${esc(item.quarter)}</strong> covering <strong>${esc(item.deptLabel || item.dept)}</strong>. Use this report to verify evaluation completeness, spot underperforming staff early, and coordinate coaching plans with Department Leads.
                        </div>
                        <section class="p-kpis">
                            <div class="p-kpi-card"><span>Total Evaluated</span><strong>${rows.length}</strong></div>
                            <div class="p-kpi-card"><span>Passed / Good</span><strong style="color:#166534;">${passedCount}</strong></div>
                            <div class="p-kpi-card"><span>Watch / At-Risk</span><strong style="color:#9f1239;">${watchRiskCount}</strong></div>
                            <div class="p-kpi-card dark"><span>Report Period</span><strong>${esc(item.quarter)}</strong></div>
                        </section>
                        ${legendHtml}
                        <h3 class="p-sec-heading">2. Employee Individual KPI Evaluation List</h3>
                    ` : `
                        <h3 class="p-sec-heading" style="margin-top:4px;">Employee Individual KPI Evaluation List (Continued)</h3>
                    `}

                    <table class="p-table">
                        <colgroup>
                            <col style="width: 5%;">
                            <col style="width: 28%;">
                            <col style="width: 16%;">
                            <col style="width: 10%;">
                            <col style="width: 13%;">
                            <col style="width: 14%;">
                            <col style="width: 14%;">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="col-nowrap">#</th>
                                ${headers.map((h, idx) => `<th class="${idx === 0 ? '' : 'col-nowrap'}">${esc(h)}</th>`).join('')}
                            </tr>
                        </thead>
                        <tbody>${tableRows}</tbody>
                    </table>

                    ${isLast ? `
                        <h3 class="p-sec-heading">3. HR Compliance Notes &amp; Follow-Up Action</h3>
                        <div class="p-ai-card" style="padding: 10px 12px;">
                            <div style="margin-bottom: 4px; color:#0f172a;"><strong>Audit Highlight:</strong> ${watchRiskCount} employee(s) currently flagged under Watch / At-Risk out of ${rows.length} total records.</div>
                            <div style="color:#475569; margin-bottom: 8px;">HR Recommendation: Follow up on any staff with incomplete monthly evaluations (0/3 or 1/3 months) and schedule alignment check-ins before the next quarter cycle closes.</div>
                            <div style="border-top: 1px dashed #cbd5e1; padding-top: 6px; color:#64748b; font-size: 9.5px;">
                                HR Remarks: ___________________________________________________________________________________________
                            </div>
                        </div>
                        ${this.renderSignatures()}
                    ` : ''}
                </div>
            `;
        }).join('');
    },

    // 2. EMERGENCY LEAVE & ATTENDANCE IMPACT + 3. AT-RISK & WORKLOAD HEALTH
    rich_report(item, snap, logoUrl, config) {
        const rows = Array.isArray(snap.rows) ? snap.rows : [];
        const headers = Array.isArray(snap.headers) ? snap.headers : [];
        const statusIdx = headers.findIndex(h => String(h).toLowerCase() === 'status');

        let optimalCount = 0, issueCount = 0;
        rows.forEach(r => {
            const st = statusIdx >= 0 ? String(r[statusIdx] || '').toUpperCase() : '';
            if (['PASSED', 'NORMAL', 'APPROVED', 'OPTIMAL', 'GOOD', 'ON TRACK'].includes(st)) optimalCount++;
            if (['WATCH', 'RISK', 'AT-RISK', 'DEDUCTED', 'ACTION NEEDED'].includes(st)) issueCount++;
        });

        const legendHtml = this.renderLegend(snap);
        const pages = this.paginateRows(rows, legendHtml ? 10 : 11, 18);
        let runningIdx = 0;

        return pages.map((pageRows, pIdx) => {
            const isFirst = pIdx === 0;
            const isLast = pIdx === pages.length - 1;
            const tableRows = pageRows.length
                ? pageRows.map(r => {
                    runningIdx++;
                    return `
                        <tr>
                            <td class="col-nowrap" style="color:#64748b; width:32px;">${runningIdx}</td>
                            ${r.map((val, cIdx) => {
                                if (cIdx === 0) return `<td class="col-dept" style="white-space:normal;">${esc(val)}</td>`;
                                if (cIdx === statusIdx) return `<td class="col-nowrap"><span class="p-badge ${this.badgeClass(val)}">${esc(val)}</span></td>`;
                                return `<td class="col-nowrap" style="white-space:normal;">${esc(val)}</td>`;
                            }).join('')}
                        </tr>
                    `;
                }).join('')
                : `<tr><td colspan="${headers.length + 1}" class="col-nowrap">No records available for this period.</td></tr>`;

            return `
                <div class="print-page" style="${isFirst ? '' : 'page-break-before: always; break-before: page;'}">
                    ${this.renderHeader(item, logoUrl, 'INFINITE LOOP MEDIA SDN BHD &bull; E-KPI SYSTEM', [
                        { label: 'Period', value: esc(item.quarter) },
                        { label: 'Total Records', value: rows.length },
                        { label: 'Generated On', value: fmtDate(item.createdAt) }
                    ], !isFirst)}

                    ${isFirst ? `
                        <h3 class="p-sec-heading">1. Executive Summary &amp; Risk Context</h3>
                        <div class="p-summary-note">${config.summary}</div>
                        <section class="p-kpis">
                            <div class="p-kpi-card"><span>Total Records</span><strong>${rows.length}</strong></div>
                            <div class="p-kpi-card"><span>${config.okLabel}</span><strong style="color:#166534;">${optimalCount}</strong></div>
                            <div class="p-kpi-card"><span>${config.warnLabel}</span><strong style="color:#9f1239;">${issueCount}</strong></div>
                            <div class="p-kpi-card dark"><span>Report Period</span><strong>${esc(item.quarter)}</strong></div>
                        </section>
                        ${legendHtml}
                        <h3 class="p-sec-heading">2. ${config.tableTitle}</h3>
                    ` : `
                        <h3 class="p-sec-heading" style="margin-top:4px;">${config.tableTitle} (Continued)</h3>
                    `}

                    <table class="p-table" style="table-layout: auto;">
                        <thead>
                            <tr>
                                <th class="col-nowrap" style="width:32px;">#</th>
                                ${headers.map((h, cIdx) => `<th class="${cIdx === 0 ? '' : 'col-nowrap'}">${esc(h)}</th>`).join('')}
                            </tr>
                        </thead>
                        <tbody>${tableRows}</tbody>
                    </table>

                    ${isLast ? `
                    <div class="p-end-block">
                        <h3 class="p-sec-heading">3. HR Recommendations &amp; Next Steps</h3>
                        <div class="p-ai-card" style="padding: 10px 12px;">
                            <div style="margin-bottom: 4px; color:#0f172a;"><strong>Key Takeaway:</strong> ${issueCount} record(s) require HR review or monitoring under ${config.shortLabel}.</div>
                            <div style="color:#475569; margin-bottom: 8px;">${config.recommendation}</div>
                            <div style="border-top: 1px dashed #cbd5e1; padding-top: 6px; color:#64748b; font-size: 9.5px;">
                                HR Remarks: ___________________________________________________________________________________________
                            </div>
                        </div>
                        ${this.renderSignatures()}
                    </div>
                    ` : ''}
                </div>
            `;
        }).join('');
    }
};
</script>