<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Material+Symbols+Outlined:wght,FILL@400..700,0..1" rel="stylesheet">
<style>
    :root {
        --verdant-bg: #235347;
        --verdant-surface: rgba(0, 17, 18, 0.82);
        --verdant-surface-strong: rgba(0, 17, 18, 0.9);
        --verdant-surface-soft: rgba(4, 43, 44, 0.72);
        --verdant-border: rgba(181, 231, 215, 0.10);
        --verdant-border-strong: rgba(181, 231, 215, 0.18);
        --verdant-text: #e1fcfc;
        --verdant-muted: #97b0b1;
        --verdant-primary: #b5e7d7;
        --verdant-primary-dim: #79aa9b;
        --verdant-tertiary: #aaffdc;
        --verdant-warning: #f4c95d;
        --verdant-danger: #ff9b96;
        --verdant-shadow: 0 28px 80px rgba(0, 0, 0, 0.28);
    }

    body.verdant-theme {
        min-height: 100vh;
        background:
            radial-gradient(circle at top right, rgba(170, 255, 220, 0.18), transparent 28%),
            radial-gradient(circle at bottom left, rgba(0, 253, 193, 0.12), transparent 30%),
            linear-gradient(180deg, #235347 0%, #183f37 100%);
        color: var(--verdant-text);
        font-family: 'Manrope', sans-serif;
        position: relative;
    }

    body.verdant-theme::before,
    body.verdant-theme::after {
        content: '';
        position: fixed;
        inset: auto;
        pointer-events: none;
        z-index: 0;
        filter: blur(90px);
        opacity: 0.55;
    }

    body.verdant-theme::before {
        width: 320px;
        height: 320px;
        top: 4rem;
        right: 3rem;
        background: rgba(181, 231, 215, 0.16);
    }

    body.verdant-theme::after {
        width: 380px;
        height: 380px;
        left: 1rem;
        bottom: 1rem;
        background: rgba(0, 253, 193, 0.12);
    }

    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 550, 'GRAD' 0, 'opsz' 24;
        line-height: 1;
    }

    .verdant-shell,
    .verdant-content {
        position: relative;
        z-index: 1;
    }

    .verdant-sidebar {
        background: var(--verdant-surface-strong);
        border: 1px solid var(--verdant-border);
        backdrop-filter: blur(28px);
        box-shadow: var(--verdant-shadow);
    }

    .verdant-sidenav {
        background: rgba(0, 17, 18, 0.9);
        backdrop-filter: blur(24px);
        border: none;
        box-shadow: var(--verdant-shadow);
    }

    .verdant-sidenav-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-left: 1.5rem;
        padding: 1rem 2rem;
        color: #97b0b1;
        border-radius: 999px 0 0 999px;
        transition: color 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
    }

    .verdant-sidenav-link:hover {
        color: #e1fcfc;
        background: rgba(181, 231, 215, 0.10);
        transform: translateX(2px);
    }

    .verdant-sidenav-link.is-active {
        color: #e1fcfc;
        background: var(--verdant-bg);
    }

    .verdant-sidenav-link.is-active::before,
    .verdant-sidenav-link.is-active::after {
        content: '';
        position: absolute;
        right: 0;
        width: 2rem;
        height: 2rem;
        border-radius: 999px;
        pointer-events: none;
    }

    .verdant-sidenav-link.is-active::before {
        top: -2rem;
        box-shadow: 16px 16px 0 0 var(--verdant-bg);
    }

    .verdant-sidenav-link.is-active::after {
        bottom: -2rem;
        box-shadow: 16px -16px 0 0 var(--verdant-bg);
    }

    .verdant-sidenav-link .material-symbols-outlined {
        font-size: 1.35rem;
        font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
    }

    .verdant-sidenav-link.is-active .material-symbols-outlined {
        font-variation-settings: 'FILL' 1, 'wght' 650, 'GRAD' 0, 'opsz' 24;
    }

    .verdant-sidenav-utility {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border-radius: 999px;
        color: #97b0b1;
        transition: color 0.2s ease, background-color 0.2s ease;
    }

    .verdant-sidenav-utility:hover {
        color: #e1fcfc;
        background: rgba(181, 231, 215, 0.10);
    }

    .verdant-sidebar-profile {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.65rem;
        background: rgba(0, 0, 0, 0.28);
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    .verdant-header {
        background: rgba(35, 83, 71, 0.72);
        border-bottom: 1px solid var(--verdant-border);
        backdrop-filter: blur(18px);
        box-shadow: 0 12px 36px rgba(0, 0, 0, 0.18);
    }

    .verdant-card {
        background: var(--verdant-surface);
        border: 1px solid var(--verdant-border);
        backdrop-filter: blur(24px);
        box-shadow: var(--verdant-shadow);
    }

    .verdant-card-soft {
        background: var(--verdant-surface-soft);
        border: 1px solid var(--verdant-border);
        backdrop-filter: blur(18px);
        box-shadow: 0 18px 48px rgba(0, 0, 0, 0.22);
    }

    .verdant-divider {
        background: rgba(255, 255, 255, 0.08);
    }

    .verdant-muted {
        color: var(--verdant-muted);
    }

    .verdant-kicker {
        color: rgba(181, 231, 215, 0.62);
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.32em;
        text-transform: uppercase;
    }

    .verdant-title {
        color: var(--verdant-text);
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .verdant-nav-item {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 0.95rem 1.1rem;
        border-radius: 1.5rem;
        color: var(--verdant-muted);
        border: 1px solid transparent;
        transition: 0.22s ease;
    }

    .verdant-nav-item:hover {
        color: var(--verdant-text);
        background: rgba(181, 231, 215, 0.08);
        border-color: rgba(181, 231, 215, 0.08);
        transform: translateX(2px);
    }

    .verdant-nav-item.is-active {
        color: var(--verdant-text);
        background: linear-gradient(135deg, rgba(181, 231, 215, 0.22), rgba(121, 170, 155, 0.10));
        border-color: rgba(181, 231, 215, 0.14);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04), 0 18px 38px rgba(0, 0, 0, 0.22);
    }

    .verdant-nav-item .material-symbols-outlined {
        font-size: 1.25rem;
    }

    .verdant-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        background: linear-gradient(135deg, rgba(181, 231, 215, 0.24), rgba(170, 255, 220, 0.18));
        color: var(--verdant-text);
        border: 1px solid var(--verdant-border-strong);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.22);
    }

    .verdant-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.85rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        border: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.06);
        color: var(--verdant-text);
    }

    .verdant-chip--accent {
        background: rgba(170, 255, 220, 0.12);
        color: var(--verdant-tertiary);
        border-color: rgba(170, 255, 220, 0.16);
    }

    .verdant-chip--warning {
        background: rgba(244, 201, 93, 0.12);
        color: var(--verdant-warning);
        border-color: rgba(244, 201, 93, 0.18);
    }

    .verdant-chip--danger {
        background: rgba(255, 155, 150, 0.12);
        color: var(--verdant-danger);
        border-color: rgba(255, 155, 150, 0.18);
    }

    .verdant-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        padding: 0.9rem 1.3rem;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 800;
        letter-spacing: 0.01em;
        transition: 0.2s ease;
    }

    .verdant-button:hover {
        transform: translateY(-1px);
    }

    .verdant-button--primary {
        color: #0d2d26;
        background: linear-gradient(135deg, var(--verdant-primary), var(--verdant-primary-dim));
        box-shadow: 0 16px 30px rgba(0, 0, 0, 0.18);
    }

    .verdant-button--ghost {
        color: var(--verdant-primary);
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(181, 231, 215, 0.14);
    }

    .verdant-input {
        width: 100%;
        border-radius: 999px;
        border: 1px solid rgba(181, 231, 215, 0.10);
        background: rgba(0, 0, 0, 0.18);
        color: var(--verdant-text);
        padding: 0.8rem 1rem;
        transition: 0.2s ease;
    }

    .verdant-input::placeholder {
        color: rgba(225, 252, 252, 0.48);
    }

    .verdant-input:focus {
        outline: none;
        border-color: rgba(181, 231, 215, 0.26);
        box-shadow: 0 0 0 4px rgba(181, 231, 215, 0.07);
    }

    .verdant-stat-label {
        color: rgba(225, 252, 252, 0.66);
        font-size: 0.8rem;
        font-weight: 600;
    }

    .verdant-stat-value {
        color: var(--verdant-text);
        font-weight: 800;
        letter-spacing: -0.05em;
        line-height: 1;
    }

    .verdant-progress {
        height: 0.7rem;
        border-radius: 999px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.06);
    }

    .verdant-progress > span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(135deg, var(--verdant-tertiary), var(--verdant-primary));
        box-shadow: 0 0 14px rgba(181, 231, 215, 0.28);
    }

    .verdant-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.35rem 0.7rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .verdant-status--info {
        background: rgba(121, 170, 155, 0.16);
        color: var(--verdant-primary);
    }

    .verdant-status--warning {
        background: rgba(244, 201, 93, 0.14);
        color: var(--verdant-warning);
    }

    .verdant-status--success {
        background: rgba(170, 255, 220, 0.12);
        color: var(--verdant-tertiary);
    }

    .verdant-status--danger {
        background: rgba(255, 155, 150, 0.14);
        color: var(--verdant-danger);
    }

    .verdant-flash {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border-radius: 1.35rem;
        padding: 0.95rem 1.1rem;
        border: 1px solid rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(16px);
    }

    .verdant-flash--success {
        background: rgba(170, 255, 220, 0.12);
        color: var(--verdant-tertiary);
    }

    .verdant-flash--error {
        background: rgba(255, 155, 150, 0.12);
        color: var(--verdant-danger);
    }

    .verdant-flash--info {
        background: rgba(121, 170, 155, 0.16);
        color: var(--verdant-primary);
    }

    .verdant-table {
        width: 100%;
        border-collapse: collapse;
    }

    .verdant-table thead th {
        color: rgba(225, 252, 252, 0.62);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        padding: 0 0 1rem;
        text-align: left;
    }

    .verdant-table tbody tr {
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        transition: background-color 0.18s ease;
    }

    .verdant-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.03);
    }

    .verdant-table td {
        padding: 1rem 0;
        vertical-align: top;
    }

    .verdant-mobile-nav {
        background: rgba(0, 17, 18, 0.86);
        border-top: 1px solid rgba(181, 231, 215, 0.10);
        backdrop-filter: blur(24px);
        box-shadow: 0 -20px 40px rgba(0, 0, 0, 0.28);
    }

    .verdant-mobile-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.28rem;
        font-size: 0.68rem;
        color: rgba(225, 252, 252, 0.52);
        transition: 0.18s ease;
        position: relative;
    }

    .verdant-mobile-link.is-active {
        color: var(--verdant-text);
    }

    .verdant-mobile-link .material-symbols-outlined {
        font-size: 1.3rem;
    }

    .verdant-pill-panel {
        background: rgba(0, 0, 0, 0.16);
        border: 1px solid rgba(181, 231, 215, 0.10);
        border-radius: 999px;
    }

    .verdant-scroll::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .verdant-scroll::-webkit-scrollbar-thumb {
        background: rgba(181, 231, 215, 0.16);
        border-radius: 999px;
    }

    @media (max-width: 1023px) {
        body.verdant-theme::before,
        body.verdant-theme::after {
            opacity: 0.38;
        }
    }
</style>
