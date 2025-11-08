<style>
    /* === Barra superior === */
    .dh-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }

    .dh-bar-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
    }

    .dh-bar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dh-bar-btn {
        background-color: #3b82f6;
        color: white;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 6px;
        transition: background 0.2s;
    }

    .dh-bar-btn:hover {
        background-color: #2563eb;
    }

    /* === Área principal (compensa sidebar) === */
    .dh-content {
        margin-left: 17rem; /* largura do aside (md:w-64) + espaçamento */
        padding: 2rem;
        min-height: calc(100vh - 4rem);
        background-color: #f8fafc;
    }

    /* === Cartões de conteúdo === */
    .dh-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }

    .dh-link-edit {
        color: #2563eb;
        font-weight: 500;
        margin-right: 0.75rem;
    }
    .dh-link-del {
        color: #dc2626;
        font-weight: 500;
    }


    /* === Tabelas === */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px 16px;
        text-align: left;
    }

    thead {
        background: #f1f5f9;
        font-weight: 600;
        color: #334155;
    }

    tbody tr {
        border-bottom: 1px solid #e2e8f0;
    }

    tbody tr:hover {
        background: #f9fafb;
    }
</style>
