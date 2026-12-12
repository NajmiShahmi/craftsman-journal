# AESSS Games UI Design System — Shared Team Template

This template standardizes the AESSS UI using the Games module's established visual direction:
Pastel healthcare + child-friendly, Poppins font, rounded cards/buttons, soft shadows, clear spacing, friendly but clean.

## Theme tokens
- Primary blue: `#A7C7E7`
- Secondary lavender: `#C8B6E2`
- Background: `#F8FAFC`
- Success sage: `#D5EAD8`
- Highlight peach: `#F9DCC4`
- Text navy: `#334155`
- Font: Poppins

## Folder structure
Copy `resources/` into the Laravel project (merge folders; don't overwrite unrelated views).

- `views/layouts/aesss.blade.php`: common header, navbar, page shell, footer
- `views/components/aesss/`: reusable Blade components
- `css/aesss-theme.css`: shared tokens, sizes, typography, layout, buttons, forms, cards, tables, alerts

## Use this layout in each module page
```blade
@extends('layouts.aesss')

@section('title', 'Screening')

@section('content')
    <x-aesss.page-header
        title="Screening"
        subtitle="Manage screening activities."
    >
        <x-aesss.button href="{{ route('screening.index') }}" variant="primary">
            View Screening
        </x-aesss.button>
    </x-aesss.page-header>

    <x-aesss.card>
        <h2>Module content</h2>
        <p>Put your own module functionality inside this shared card.</p>
    </x-aesss.card>
@endsection
```

## Standard named routes for integration
Each module should expose a main route with a consistent name:
- Dashboard: `dashboard.index`
- User Management: `users.index`
- Screening: `screening.index`
- Reporting: `reports.index`
- Notifications: `notifications.index`
- Games: `game.instruction` (Games module existing route)

If your module already has a route, do not create a duplicate. Add or keep the standard name on its existing route.

## Components
- `<x-aesss.button variant="primary|secondary|success|highlight|danger">`
- `<x-aesss.card>`
- `<x-aesss.page-header title="..." subtitle="...">`
- `<x-aesss.alert type="success|error|warning|info">`
- `<x-aesss.stat-card label="..." value="..." detail="...">`
- `<x-aesss.form-field label="..." name="..." type="text">...</x-aesss.form-field>`

## Integration note
This is a shared design starter. Team should agree on route names and merge the shared layout/components once, then each module uses `@extends('layouts.aesss')` and components.
