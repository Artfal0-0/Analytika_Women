<style>
    .rs-header-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 20px;
    }

    .rs-header-row h1 {
        margin: 4px 0 0;
    }

    .rs-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .rs-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        border: none;
        border-radius: 7px;
        font-family: inherit;
        font-size: 0.92rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.18s, opacity 0.18s;
    }

    .rs-btn-primary {
        background: #172554;
        color: #ffffff;
    }

    .rs-btn-primary:hover {
        background: #1e3a8a;
    }

    .rs-btn-danger {
        background: #b91c1c;
        color: #ffffff;
    }

    .rs-btn-danger:hover {
        background: #991b1b;
    }

    .rs-btn-secondary {
        background: #e2e8f0;
        color: #1e293b;
    }

    .rs-btn-secondary:hover {
        background: #cbd5e1;
    }

    .rs-btn-outline {
        background: #ffffff;
        color: #172554;
        border: 1px solid #cbd5e1;
    }

    .rs-btn-outline:hover {
        background: #eff6ff;
        border-color: #172554;
    }

    .rs-btn-sm {
        padding: 6px 11px;
        font-size: 0.84rem;
    }

    .rs-alert {
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 0.93rem;
        line-height: 1.5;
    }

    .rs-alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .rs-alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .rs-alert-info {
        background: #eff6ff;
        color: #1e3a8a;
        border: 1px solid #bfdbfe;
    }

    .rs-alert ul {
        margin: 6px 0 0 18px;
        padding: 0;
    }

    .rs-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .riesgo-bajo {
        background: #dcfce7;
        color: #166534;
    }

    .riesgo-medio {
        background: #fef3c7;
        color: #92400e;
    }

    .riesgo-alto {
        background: #fee2e2;
        color: #991b1b;
    }

    .estado-activo {
        background: #dcfce7;
        color: #166534;
    }

    .estado-inactivo {
        background: #f1f5f9;
        color: #475569;
    }

    .rs-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 16px;
    }

    .rs-field {
        margin-bottom: 16px;
    }

    .rs-field label {
        display: block;
        margin-bottom: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
    }

    .rs-field input[type="text"],
    .rs-field input[type="number"],
    .rs-field input[type="date"],
    .rs-field select,
    .rs-field textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-family: inherit;
        font-size: 0.94rem;
        color: #1f2937;
        background: #ffffff;
    }

    .rs-field input:focus,
    .rs-field select:focus,
    .rs-field textarea:focus {
        outline: none;
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.14);
    }

    .rs-section-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .rs-section-box h2 {
        margin: 0 0 14px;
        font-size: 1.15rem;
        color: #172554;
    }

    .rs-question-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px 18px;
        margin-bottom: 12px;
    }

    .rs-question-title {
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 10px;
        line-height: 1.5;
    }

    .rs-radio-group {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .rs-radio-option {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        font-size: 0.94rem;
        padding: 6px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f8fafc;
    }

    .rs-radio-option:hover {
        background: #eff6ff;
        border-color: #93c5fd;
    }

    .rs-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin: 18px 0 24px;
    }

    .rs-kpi-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 16px 18px;
    }

    .rs-kpi-label {
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 6px;
    }

    .rs-kpi-value {
        font-size: 1.7rem;
        font-weight: 700;
        color: #172554;
    }

    .rs-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .rs-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .rs-table th,
    .rs-table td {
        text-align: left;
        padding: 11px 12px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 0.91rem;
        vertical-align: top;
    }

    .rs-table th {
        background: #f8fafc;
        color: #172554;
        font-weight: 700;
        white-space: nowrap;
    }

    .rs-bar-row {
        margin-bottom: 12px;
    }

    .rs-bar-meta {
        display: flex;
        justify-content: space-between;
        font-size: 0.88rem;
        margin-bottom: 4px;
        color: #334155;
        font-weight: 600;
    }

    .rs-bar-track {
        width: 100%;
        height: 12px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
    }

    .rs-bar-fill {
        height: 100%;
        border-radius: 999px;
        background: #1d4ed8;
    }

    .rs-path-code {
        display: inline-block;
        padding: 4px 8px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        font-family: Consolas, monospace;
        font-size: 0.82rem;
        color: #0f172a;
        word-break: break-all;
    }

    .rs-hero-cta {
        background: linear-gradient(135deg, #172554 0%, #1e3a8a 100%);
        color: #ffffff;
        border-radius: 10px;
        padding: 26px 28px;
        margin: 18px 0 24px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .rs-hero-cta h2 {
        margin: 0 0 6px;
        color: #ffffff;
        font-size: 1.35rem;
    }

    .rs-hero-cta p {
        margin: 0;
        color: #dbeafe;
        max-width: 680px;
        line-height: 1.55;
    }

    .rs-hero-cta .rs-btn-cta {
        background: #ffffff;
        color: #172554;
        padding: 12px 20px;
        font-size: 0.98rem;
    }

    .rs-hero-cta .rs-btn-cta:hover {
        background: #dbeafe;
    }
</style>
