<style>
    /* Filter Bar */
    .filter-bar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 16px;
        align-items: center;
    }

    .filter-bar input,
    .filter-bar select {
        padding: 8px 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        font-family: inherit;
        background: #f8fafc;
        color: #1a1a2e;
    }

    .filter-bar input:focus,
    .filter-bar select:focus {
        outline: none;
        border-color: #3b82f6;
        background: #fff;
    }

    .filter-bar input[type=text] {
        width: 220px;
    }

    .btn-filter {
        padding: 8px 16px;
        background: #3b82f6;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        font-family: inherit;
    }

    .btn-reset {
        padding: 8px 14px;
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        font-family: inherit;
        text-decoration: none;
        display: inline-block;
    }

    /* Section Header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .total-info {
        font-size: 12.5px;
        color: #94a3b8;
    }

    /* Pagination */
    .pagination {
        display: flex;
        gap: 6px;
        margin-top: 18px;
        align-items: center;
        flex-wrap: wrap;
    }

    .pagination a,
    .pagination span {
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 13px;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        color: #475569;
    }

    .pagination a:hover {
        background: #f1f5f9;
    }

    .pagination span.active {
        background: #3b82f6;
        color: #fff;
        border-color: #3b82f6;
    }

    .pagination span.dots {
        border: none;
        color: #94a3b8;
    }

    /* Modal Overlay */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 999;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.open {
        display: flex;
    }

    /* Modal */
    .modal {
        background: #fff;
        border-radius: 16px;
        padding: 28px 32px;
        width: 100%;
        max-width: 760px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    .modal h3 {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 20px;
    }

    .modal-close {
        float: right;
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #94a3b8;
        margin-top: -4px;
    }

    .modal-close:hover {
        color: #ef4444;
    }

    /* Detail Grid */
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 24px;
    }

    .detail-item label {
        font-size: 11px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 3px;
    }

    .detail-item span {
        font-size: 13.5px;
        color: #1a1a2e;
        font-weight: 500;
    }

    .detail-divider {
        grid-column: span 2;
        border: none;
        border-top: 1px solid #eef0f6;
        margin: 4px 0;
    }
</style>