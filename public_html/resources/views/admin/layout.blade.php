<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | @content('general.site_name') admin</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="16x16 32x32 48x48 64x64">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        :root { --admin-ink: #0c1d33; --admin-accent: #f26a36; --admin-accent-dark: #d94f21; --admin-line: #e2e8ef; --admin-paper: #f4f6f9; }
        body { min-height: 100vh; color: var(--admin-ink); background: var(--admin-paper); }
        .admin-shell { display: flex; min-height: 100vh; }
        .admin-sidebar { position: sticky; top: 0; display: flex; flex: 0 0 260px; flex-direction: column; height: 100vh; padding: 1.5rem 1rem; color: #fff; background: var(--admin-ink); overflow-y: auto; }
        .admin-brand { display: flex; align-items: center; gap: .65rem; margin: 0 .5rem 1.75rem; color: #fff; font-weight: 700; text-decoration: none; }
        .admin-brand img { width: 36px; height: auto; }
        .admin-brand small { display: block; color: rgba(255, 255, 255, .6); font-size: .75rem; font-weight: 500; }
        .admin-nav { display: flex; flex-direction: column; gap: .15rem; margin: 0; padding: 0; list-style: none; }
        .admin-nav a { display: block; padding: .55rem .75rem; border-radius: .5rem; color: rgba(255, 255, 255, .78); text-decoration: none; white-space: nowrap; }
        .admin-nav a:hover, .admin-nav a:focus-visible { color: #fff; background: rgba(255, 255, 255, .08); }
        .admin-nav a[aria-current="page"] { color: #fff; background: var(--admin-accent); }
        .admin-nav__label { margin: 1.25rem .75rem .4rem; color: rgba(255, 255, 255, .5); font-size: .72rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .admin-sidebar__footer { display: grid; gap: .5rem; margin-top: auto; padding-top: 1.5rem; }
        .admin-main { flex: 1; min-width: 0; padding: 2rem clamp(1rem, 3vw, 2.5rem) 4rem; }
        .admin-card { padding: 1.5rem; border: 1px solid var(--admin-line); border-radius: .85rem; background: #fff; }
        .btn-admin { --bs-btn-color: #fff; --bs-btn-bg: var(--admin-accent); --bs-btn-border-color: var(--admin-accent); --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--admin-accent-dark); --bs-btn-hover-border-color: var(--admin-accent-dark); --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--admin-accent-dark); --bs-btn-active-border-color: var(--admin-accent-dark); --bs-btn-disabled-bg: var(--admin-accent); --bs-btn-disabled-border-color: var(--admin-accent); }
        .form-control:focus { border-color: var(--admin-accent); box-shadow: 0 0 0 .2rem rgba(242, 106, 54, .2); }
        .admin-save-bar { position: sticky; bottom: 0; z-index: 2; display: flex; flex-wrap: wrap; gap: .75rem; align-items: center; justify-content: space-between; margin-top: 1.5rem; padding: 1rem 1.25rem; border: 1px solid var(--admin-line); border-radius: .85rem; background: rgba(255, 255, 255, .96); box-shadow: 0 -6px 18px rgba(12, 29, 51, .06); }
        .admin-drag-handle { color: #8a97a8; cursor: grab; letter-spacing: -.2em; user-select: none; }
        [data-reorder-item].is-dragging { opacity: .45; }
        @media (max-width: 991.98px) {
            .admin-shell { flex-direction: column; }
            .admin-sidebar { position: static; flex: none; height: auto; padding: 1rem; }
            .admin-brand { margin-bottom: 1rem; }
            .admin-nav { flex-direction: row; overflow-x: auto; padding-bottom: .25rem; }
            .admin-nav__label { display: none; }
            .admin-sidebar__footer { display: flex; flex-wrap: wrap; padding-top: 1rem; }
            .admin-main { padding-top: 1.5rem; }
        }
        @media (max-width: 575.98px) {
            .admin-save-bar > span { display: none; }
            .admin-save-bar .btn { width: 100%; }
        }
    </style>
</head>
<body>
    @yield('body')
    <script>
        document.addEventListener('submit', (event) => {
            const message = event.target.dataset.confirm;

            if (message && ! window.confirm(message)) {
                event.preventDefault();
            }
        });

        document.querySelectorAll('[data-reorder-form]').forEach((form) => {
            const list = form.querySelector('[data-reorder-list]');
            let dragged = null;
            const currentOrder = () => Array.from(list.querySelectorAll('[data-reorder-position]'), (input) => input.name).join();
            let orderBeforeDrag = currentOrder();

            list.addEventListener('dragstart', (event) => {
                dragged = event.target.closest('[data-reorder-item]');
                orderBeforeDrag = currentOrder();
                dragged?.classList.add('is-dragging');
                event.dataTransfer.effectAllowed = 'move';
            });

            list.addEventListener('dragover', (event) => {
                const target = event.target.closest('[data-reorder-item]');

                if (! dragged || ! target || target === dragged) {
                    return;
                }

                event.preventDefault();
                const box = target.getBoundingClientRect();
                list.insertBefore(dragged, event.clientY > box.top + box.height / 2 ? target.nextSibling : target);
            });

            list.addEventListener('dragend', () => {
                if (! dragged) {
                    return;
                }

                dragged.classList.remove('is-dragging');
                dragged = null;

                if (currentOrder() === orderBeforeDrag) {
                    return;
                }

                list.querySelectorAll('[data-reorder-position]').forEach((input, index) => {
                    input.value = index + 1;
                });
                form.requestSubmit();
            });
        });
    </script>
</body>
</html>
