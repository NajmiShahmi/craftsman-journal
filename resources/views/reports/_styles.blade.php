@push('styles')
<style>
    /* Small extras for the Reporting pages. They only use the shared AESSS theme colours. */
    .rp-badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .rp-badge-Active { background: var(--aesss-sage); }
    .rp-badge-Archived { background: #E2E8F0; color: var(--aesss-muted); }
    .rp-risk-Low { background: var(--aesss-sage); }
    .rp-risk-Medium { background: var(--aesss-peach); }
    .rp-risk-High { background: #F8D7DA; color: #7F1D1D; }
    .rp-type { font-weight: 600; }
    .rp-sub { display: block; font-size: 12px; color: var(--aesss-muted); }
    .rp-filters { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)) auto; gap: 12px; align-items: end; }
    .rp-filters label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; }
    .rp-actions { display: flex; gap: 6px; flex-wrap: wrap; }
    .rp-actions .aesss-btn { min-height: 34px; padding: 6px 12px; font-size: 13px; }
    .rp-actions form { margin: 0; }
    .rp-empty { text-align: center; padding: 40px 20px; }
    .rp-empty-icon { font-size: 40px; }
    .rp-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
    .rp-detail { display: grid; grid-template-columns: 170px 1fr; gap: 10px 16px; margin: 0; }
    .rp-detail dt { font-weight: 600; font-size: 14px; }
    .rp-detail dd { margin: 0; color: var(--aesss-muted); }
    .rp-bar { height: 12px; border-radius: 999px; background: #EEF4FA; overflow: hidden; margin: 6px 0 14px; }
    .rp-bar span { display: block; height: 100%; border-radius: 999px; }
    .rp-note { font-size: 13px; }
    .rp-pagination { margin-top: 16px; }
    .rp-pagination .pagination { display: flex; justify-content: center; gap: 8px; list-style: none; padding: 0; }
    .rp-pagination .pagination li a, .rp-pagination .pagination li span { display: inline-block; padding: 8px 16px; border-radius: 12px; background: white; border: 1px solid var(--aesss-border); font-size: 13px; font-weight: 600; }
    .rp-pagination .pagination li.disabled span { color: var(--aesss-muted); opacity: .6; }
    .rp-pagination .pagination li a:hover { background: var(--aesss-blue); }
    .rp-type-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
    .rp-type-card { position: relative; display: block; padding: 16px; border: 2px solid var(--aesss-border); border-radius: 16px; cursor: pointer; background: white; }
    .rp-type-card input { position: absolute; opacity: 0; }
    .rp-type-card strong { display: block; font-size: 15px; }
    .rp-type-card small { color: var(--aesss-muted); font-size: 12px; }
    .rp-type-card:has(input:checked) { border-color: var(--aesss-blue); background: #EAF3FB; }
    .rp-type-card:has(input:focus-visible) { outline: 2px solid var(--aesss-lavender); }
    .rp-who { font-size: 13px; color: var(--aesss-muted); }
    .rp-who { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 18px; }
    .rp-who form { display: inline; margin: 0; }
    .rp-link { background: none; border: 0; padding: 0; font: inherit; color: var(--aesss-navy); text-decoration: underline; cursor: pointer; }
    @media (max-width: 900px) {
        .rp-filters { grid-template-columns: 1fr 1fr; }
        .rp-type-cards, .rp-grid-2 { grid-template-columns: 1fr; }
        .rp-detail { grid-template-columns: 1fr; }
    }
</style>
@endpush
