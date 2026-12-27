import React, { useEffect, useMemo, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';

const host = document.getElementById('live-status-react');
const initialDataNode = document.getElementById('live-status-initial-data');

const statusDetails = {
    recording: { label: 'OPNAME LOOPT', title: 'Opname loopt', group: 'live' },
    uploading: { label: 'OPSLAAN', title: 'Opname wordt opgeslagen', group: 'live' },
    live: { label: 'LIVE', title: 'Nu live', group: 'live' },
    offline: { label: 'OFFLINE', title: 'Offline', group: 'offline' },
    unknown: { label: 'ONBEKEND', title: 'Status onbekend', group: 'attention' },
    error: { label: 'FOUT', title: 'Controle mislukt', group: 'attention' },
    needs_setup: { label: 'INSTELLEN', title: 'Instelling vereist', group: 'attention' },
};

const filterOptions = [
    { id: 'all', label: 'Alle accounts' },
    { id: 'live', label: 'Live' },
    { id: 'offline', label: 'Offline' },
    { id: 'attention', label: 'Aandacht nodig' },
];

function getInitials(account) {
    return account
        .split(/[_-]+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
}

function formatCheckedAt(value) {
    if (!value) return 'Nog geen controle';

    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return 'Tijdstip onbekend';

    return new Intl.DateTimeFormat('nl-NL', {
        day: 'numeric',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
    }).format(date);
}

function AnimatedNumber({ value }) {
    const numericValue = Math.max(0, Math.round(Number(value) || 0));
    const formattedValue = numericValue.toLocaleString('en-US');

    useEffect(() => {
        if (document.getElementById('live-digit-roll-styles')) return;

        const style = document.createElement('style');
        style.id = 'live-digit-roll-styles';
        style.textContent = `
            .live-digit-roll { display: inline-flex; align-items: baseline; white-space: nowrap; font-variant-numeric: tabular-nums; }
            .live-digit-roll__digit { position: relative; display: inline-block; height: 1em; line-height: 1em; overflow: hidden; vertical-align: bottom; }
            .live-digit-roll__track { display: flex; flex-direction: column; line-height: 1em; transform: translateY(var(--digit-offset)); transition: transform 720ms cubic-bezier(.22,.75,.18,1); will-change: transform; }
            .live-digit-roll__face { display: block; height: 1em; line-height: 1em; }
            .live-digit-roll__separator { display: inline-block; line-height: 1em; }
            @media (prefers-reduced-motion: reduce) { .live-digit-roll__track { transition: none; } }
        `;
        document.head.appendChild(style);
    }, []);

    const characters = Array.from(formattedValue, (character, index) => {
        if (!/\\d/.test(character)) {
            return React.createElement('span', {
                className: 'live-digit-roll__separator',
                key: `separator-${index}`,
                'aria-hidden': 'true',
            }, character);
        }

        const digit = Number(character);
        return React.createElement('span', {
            className: 'live-digit-roll__digit',
            key: `digit-${index}`,
            'aria-hidden': 'true',
        }, React.createElement('span', {
            className: 'live-digit-roll__track',
            style: { '--digit-offset': `-${digit}em` },
        }, ...Array.from({ length: 10 }, (_, number) => React.createElement('span', {
            className: 'live-digit-roll__face',
            key: number,
        }, number))));
    });

    return React.createElement('strong', {
        className: 'live-stat-number live-digit-roll',
        'aria-label': numericValue.toLocaleString('nl-NL'),
        role: 'img',
    }, ...characters);
}

function AccountCard({ account, status, onStop, stopping, onRemove, removing }) {
    const state = statusDetails[status.status] ? status.status : 'unknown';
    const details = statusDetails[state];
    const hasSavedRecording = Boolean(status.last_saved);

    return React.createElement('article', {
        className: 'live-status-box',
        'data-status': state,
    },
    React.createElement('div', { className: 'live-status-head' },
        React.createElement('span', { className: 'live-avatar', 'aria-hidden': 'true' }, getInitials(account)),
        React.createElement('span', { className: `live-pill ${state}`, title: details.title }, details.label),
    ),
    React.createElement('div', { className: 'live-account-title' },
        React.createElement('strong', null, `@${account}`),
        React.createElement('span', { className: 'live-account-caption' }, 'Chaturbate-account'),
    ),
    React.createElement('p', { className: 'live-status-message' }, status.message || details.title),
    state === 'recording' && React.createElement('button', {
        type: 'button',
        className: 'live-stop-recording',
        disabled: stopping,
        onClick: () => onStop(account),
    }, stopping ? 'Opslaan…' : 'Stoppen en opslaan'),
    state === 'uploading' && React.createElement('p', { className: 'live-stop-pending', role: 'status' }, 'Opname wordt opgeslagen…'),
    React.createElement('div', { className: 'live-card-details' },
        React.createElement('div', { className: 'live-card-detail' },
            React.createElement('span', { className: 'live-detail-icon', 'aria-hidden': 'true' }, '↻'),
            React.createElement('span', null,
                React.createElement('small', null, 'Laatst gecontroleerd'),
                React.createElement('strong', null, formatCheckedAt(status.checked_at)),
            ),
        ),
        hasSavedRecording && React.createElement('div', { className: 'live-card-detail live-recording-detail' },
            React.createElement('span', { className: 'live-detail-icon', 'aria-hidden': 'true' }, '✓'),
            React.createElement('span', null,
                React.createElement('small', null, 'Laatste opname'),
                React.createElement('strong', { title: status.last_saved }, status.last_saved),
            ),
        ),
    ),
    React.createElement('div', { className: 'live-status-footer' },
        React.createElement('button', { type: 'button', className: 'live-remove-account', disabled: removing || state === 'recording' || state === 'uploading', onClick: () => onRemove(account) }, removing ? 'Verwijderen…' : 'Account verwijderen'),
        React.createElement('a', {
            className: 'live-muted',
            href: `https://chaturbate.com/${encodeURIComponent(account)}/`,
            target: '_blank',
            rel: 'noopener noreferrer',
        }, 'Open bronpagina', React.createElement('span', { 'aria-hidden': 'true' }, ' ↗')),
    ));
}

function LiveAccountCards({ accounts, initialStatuses, statusUrl, stopUrl, accountsUrl }) {
    const [accountList, setAccountList] = useState(accounts);
    const [newAccount, setNewAccount] = useState('');
    const [accountBusy, setAccountBusy] = useState(false);
    const [removingAccounts, setRemovingAccounts] = useState({});
    const [statuses, setStatuses] = useState(initialStatuses);
    const [query, setQuery] = useState('');
    const [activeFilter, setActiveFilter] = useState('all');
    const [connection, setConnection] = useState('checking');
    const [stoppingAccounts, setStoppingAccounts] = useState({});

    useEffect(() => {
        let isMounted = true;

        async function refreshStatuses() {
            try {
                const response = await fetch(statusUrl, {
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Statuscontrole mislukt (HTTP ${response.status})`);
                }

                const nextStatuses = await response.json();
                if (!isMounted || !nextStatuses || typeof nextStatuses !== 'object') return;

                setStatuses((current) => ({ ...current, ...nextStatuses }));
                setConnection('connected');
            } catch (error) {
                if (!isMounted) return;

                setConnection('error');
                console.warn('[LiveRecordings] Status verversen is niet gelukt.', error);
            }
        }

        refreshStatuses();
        const interval = window.setInterval(refreshStatuses, 15000);

        return () => {
            isMounted = false;
            window.clearInterval(interval);
        };
    }, [statusUrl]);

    async function stopRecording(account) {
        if (stoppingAccounts[account]) return;
        setStoppingAccounts((current) => ({ ...current, [account]: true }));
        try {
            const response = await fetch(`${stopUrl}/${encodeURIComponent(account)}/stop`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });
            const payload = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(payload.message || 'Stopverzoek kon niet worden verzonden.');
            setStatuses((current) => ({
                ...current,
                [account]: { ...current[account], status: 'uploading', message: 'Stopverzoek ontvangen; opname wordt opgeslagen.' },
            }));
        } catch (error) {
            window.alert(error?.message || 'Stoppen en opslaan is mislukt.');
        } finally {
            setStoppingAccounts((current) => ({ ...current, [account]: false }));
        }
    }

    async function addAccount(event) {
        event.preventDefault();
        if (accountBusy || !newAccount.trim()) return;
        setAccountBusy(true);
        try {
            const response = await fetch(accountsUrl, {
                method: 'POST', credentials: 'same-origin',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                body: JSON.stringify({ account: newAccount.trim() }),
            });
            const payload = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(payload.message || 'Account toevoegen is mislukt.');
            setAccountList((current) => current.includes(payload.account) ? current : [...current, payload.account].sort());
            setStatuses((current) => ({ ...current, [payload.account]: { status: 'unknown', message: 'Account toegevoegd; eerste controle volgt.' } }));
            setNewAccount('');
        } catch (error) { window.alert(error?.message || 'Account toevoegen is mislukt.'); }
        finally { setAccountBusy(false); }
    }

    async function removeAccount(account) {
        if (removingAccounts[account]) return;
        if (!window.confirm('Account @' + account + ' verwijderen uit de monitoring? Een lopende opname wordt eerst afgerond en per e-mail verwerkt.')) return;
        setRemovingAccounts((current) => ({ ...current, [account]: true }));
        try {
            const response = await fetch(accountsUrl + '/' + encodeURIComponent(account), {
                method: 'DELETE', credentials: 'same-origin',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
            });
            const payload = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(payload.message || 'Account verwijderen is mislukt.');
            setAccountList((current) => current.filter((value) => value !== account));
        } catch (error) { window.alert(error?.message || 'Account verwijderen is mislukt.'); }
        finally { setRemovingAccounts((current) => ({ ...current, [account]: false })); }
    }

    const counts = useMemo(() => accountList.reduce((summary, account) => {
        const state = statusDetails[statuses[account]?.status] ? statuses[account].status : 'unknown';
        summary[statusDetails[state].group] += 1;
        return summary;
    }, { live: 0, offline: 0, attention: 0 }), [accountList, statuses]);

    const visibleAccounts = useMemo(() => {
        const normalizedQuery = query.trim().replace(/^@/, '').toLocaleLowerCase('nl-NL');

        return accountList.filter((account) => {
            const state = statusDetails[statuses[account]?.status] ? statuses[account].status : 'unknown';
            const matchesQuery = account.toLocaleLowerCase('nl-NL').includes(normalizedQuery);
            const matchesFilter = activeFilter === 'all' || statusDetails[state].group === activeFilter;

            return matchesQuery && matchesFilter;
        });
    }, [accountList, activeFilter, query, statuses]);

    return React.createElement(React.Fragment, null,
        React.createElement('form', { className: 'live-account-add', onSubmit: addAccount },
            React.createElement('label', { htmlFor: 'live-new-account' }, 'Chaturbate-account toevoegen'),
            React.createElement('div', { className: 'live-account-add-row' },
                React.createElement('input', { id: 'live-new-account', type: 'text', value: newAccount, onChange: (event) => setNewAccount(event.target.value), placeholder: 'Plak een Chaturbate-link of gebruikersnaam', autoComplete: 'off' }),
                React.createElement('button', { type: 'submit', disabled: accountBusy || !newAccount.trim() }, accountBusy ? 'Toevoegen…' : 'Account toevoegen'),
            ),
        ),
        React.createElement('div', { className: 'live-overview', 'aria-label': 'Accountoverzicht' },
            React.createElement('div', { className: 'live-overview-heading' },
                React.createElement('div', null,
                    React.createElement('span', { className: 'live-section-kicker' }, 'LIVE MONITORING'),
                    React.createElement('h2', null, 'Accountoverzicht'),
                ),
                React.createElement('span', {
                    className: `live-connection ${connection}`,
                    role: 'status',
                    'aria-live': 'polite',
                },
                React.createElement('span', { className: 'live-connection-dot', 'aria-hidden': 'true' }),
                connection === 'connected' ? 'Automatisch bijgewerkt' : connection === 'error' ? 'Bijwerken mislukt' : 'Status ophalen…'),
            ),
            React.createElement('div', { className: 'live-overview-stats' },
                React.createElement('div', { className: 'live-stat-card live-stat-total' },
                    React.createElement('span', null, 'Accounts'),
                    React.createElement(AnimatedNumber, { value: accounts.length }),
                    React.createElement('small', null, 'in monitoring'),
                ),
                React.createElement('div', { className: 'live-stat-card live-stat-live' },
                    React.createElement('span', null, 'Live'),
                    React.createElement(AnimatedNumber, { value: counts.live }),
                    React.createElement('small', null, 'nu online'),
                ),
                React.createElement('div', { className: 'live-stat-card live-stat-offline' },
                    React.createElement('span', null, 'Offline'),
                    React.createElement(AnimatedNumber, { value: counts.offline }),
                    React.createElement('small', null, 'worden gevolgd'),
                ),
                React.createElement('div', { className: 'live-stat-card live-stat-attention' },
                    React.createElement('span', null, 'Aandacht'),
                    React.createElement(AnimatedNumber, { value: counts.attention }),
                    React.createElement('small', null, 'status onbekend of fout'),
                ),
            ),
            React.createElement('div', { className: 'live-card-toolbar' },
                React.createElement('label', { className: 'live-search' },
                    React.createElement('span', { className: 'live-search-icon', 'aria-hidden': 'true' }, '⌕'),
                    React.createElement('span', { className: 'sr-only' }, 'Zoek een account'),
                    React.createElement('input', {
                        type: 'search',
                        value: query,
                        onChange: (event) => setQuery(event.target.value),
                        placeholder: 'Zoek op accountnaam…',
                    }),
                    query && React.createElement('button', {
                        type: 'button',
                        className: 'live-search-clear',
                        onClick: () => setQuery(''),
                        'aria-label': 'Zoekopdracht wissen',
                    }, '×'),
                ),
                React.createElement('div', { className: 'live-filter-list', role: 'group', 'aria-label': 'Filter accounts op status' },
                    ...filterOptions.map((filter) => React.createElement('button', {
                        key: filter.id,
                        type: 'button',
                        className: `live-filter-button${activeFilter === filter.id ? ' active' : ''}`,
                        onClick: () => setActiveFilter(filter.id),
                        'aria-pressed': activeFilter === filter.id,
                    }, filter.label)),
                ),
            ),
            React.createElement('div', { className: 'live-result-label', 'aria-live': 'polite' },
                `${visibleAccounts.length} ${visibleAccounts.length === 1 ? 'account' : 'accounts'}`,
                activeFilter !== 'all' || query ? ' gevonden' : ' worden gevolgd',
            ),
        ),
        visibleAccounts.length
            ? React.createElement('div', { className: 'live-status-grid' },
                ...visibleAccounts.map((account) => React.createElement(AccountCard, {
                    key: account,
                    account,
                    status: statuses[account] || { status: 'unknown', message: 'Status wordt opgehaald.' },
                    onStop: stopRecording,
                    stopping: Boolean(stoppingAccounts[account]),
                    onRemove: removeAccount,
                    removing: Boolean(removingAccounts[account]),
                })),
            )
            : React.createElement('div', { className: 'live-empty live-filter-empty' },
                'Geen accounts gevonden. Pas je zoekopdracht of statusfilter aan.',
            ),
    );
}

if (host && initialDataNode) {
    try {
        const initialData = JSON.parse(initialDataNode.textContent);

        createRoot(host).render(React.createElement(LiveAccountCards, {
            accounts: initialData.accounts,
            initialStatuses: initialData.statuses,
            statusUrl: host.dataset.statusUrl,
            stopUrl: host.dataset.stopUrl,
            accountsUrl: host.dataset.accountsUrl,
        }));
        document.querySelectorAll('.live-item video').forEach((video) => {
            video.addEventListener('error', () => {
                const error = video.closest('.live-item')?.querySelector('[data-video-error]');
                if (error) error.dataset.visible = 'true';
            });
        });
    } catch (error) {
        console.warn('[LiveRecordings] React-kaarten konden niet worden gestart; de basisweergave blijft actief.', error);
    }
}
