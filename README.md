# Zigpaw Partners

## Booking setup, business profiles and team management

Booking detail shows the current opening note and the authorized conversation, newest messages first, ten per page. A failed conversation read has its own retry. An explicit branch pause turns off incoming requests at that branch even if its provider accepts requests elsewhere. Completion is available from the confirmed appointment start. After a provider proposes a time, its provider reminder stops. The customer can receive one reminder in the Updates inbox during the final day before their decision deadline.

Revenue shows each commission status separately for each currency. Approved payable, paid, pending and reversed amounts retain their individual labels. Platform supplies integer minor-unit amounts and the settlement currency. Business formats individual amounts and totals using the currency policy generated from the Platform Business contract. Regenerate the bindings when that policy changes. An unsupported currency or invalid amount shows “Unavailable”. A flat fee follows the agreement currency even when the customer paid in a different currency.

When two operators edit one location, Booking setup keeps the second operator’s draft and shows **Reload latest settings**. This action asks before discarding the draft. Weekly hours may repeat in different seasons. A conflict requires active rules to cover the same weekday, date and time.

The profile form sends only changed fields. Saving a verified profile without changing its details preserves verification. Managers may grant Viewer and Operator. Owners may also grant Manager and Finance. The team screen follows the available actions returned for each membership.

Approved referral partners can copy their code from **Partner programs**. When clipboard access is unavailable, the displayed code can be selected and copied manually.

## November 25 — Patient search and booking responses

Open a booking from Overview or the booking queue to review its exact request, appointment timezone and current Platform actions. The queue prioritizes open requests by response deadline. More statuses opens the full booking history filters. Signing in or choosing an organisation from a filtered queue restores its page and status. Back to booking requests restores the selected filter, page and row. When a decision removes the booking from the filter, keyboard focus returns to the selected filter. If the queue has shrunk, it opens the last remaining page. Switching organisations from a verified booking opens the new organisation’s booking queue. An initial organisation choice can still open the original booking link. A confirmed decision requires a matching Platform receipt. Opening a patient profile for an appointment checks the current grant and patient again. Leaving the page clears the transient profile. Sign-in retains an authorized exact destination.

Changing booking locations prompts staff to keep or discard unsaved scheduling edits. Service rows and editors show both the provider and the branch they cover. Creating a draft opens the editor for the exact service returned by Platform, including when it sorts onto a different list page. Paging revenue refreshes the selected ledger and keeps its current rows and page if the read fails.

Clinical patient-name searches use a JSON body. A ten-minute encrypted search is bound to the clinical login, organization and browser session. Results can be paged without putting the name in a URL. An expired search can be restarted. A patient list page that disappeared is read again at its last available page. The expiring-patient view uses Platform's 30-day window and displays the precise UTC deadline. Historical grants show when access expired or was revoked and list current permissions.

The portal consumes the generated Business and Clinical contracts. The Platform owns the workflow rules and current authority. The relevant framework features are documented in [Laravel pagination](https://laravel.com/docs/13.x/pagination), [Laravel encryption](https://laravel.com/docs/13.x/encryption) and [Livewire URL parameters](https://livewire.laravel.com/docs/4.x/url).


## November 20 — clinical patient and submission confirmation

Clinical detail pages verify the requested grant and submission identities.
The patient page also checks that the care records belong to the patient named
by the grant. The care form opens only for a verified submission grant and
confirms a write only when Platform returns a submission ID for that patient.
An incomplete or mismatched receipt keeps the original retry key. The clinician
can retry the same records or review what arrived from submission history.

Nine synthetic regressions reproduced the prior behavior. The full PHP suite
passes **332 tests / 2,398 assertions**, plus three JavaScript tests, PHPStan,
Pint, both contract checks and the production build. The installed asset bundle
matches the verified build. [Livewire 4 property security](https://livewire.laravel.com/docs/4.x/security) · [Platform handoff](../zigpaw-platform/HANDOFF.md)

## November 19 — clinical session recovery

The published security repair passed GitHub Actions. The later local clinical
chooser recovery passes **323 tests / 2,321 assertions**, both contract checks,
Pint, PHPStan, JavaScript tests and a production build. The normal Herd
clinical sign-in screen fits 390 px. Automated 401 and transient-failure cases
cover the chooser and check that management authority is preserved.
[Platform HANDOFF](../zigpaw-platform/HANDOFF.md)

## November 19 — Consumers, Partners and normal Herd hosts

The Partners hostname and both existing management/clinical OAuth callbacks are
renamed on normal Herd. Fresh verification passes **319 PHP tests / 2,271
assertions**, **three JavaScript cases**, both contract checks, Pint, configured
static analysis and the production build. PHPStan reports zero analysis errors;
its launcher still reports Herd's duplicate-module startup warning.

Native sign-in returns to the Partners host. A disabled-feature 404 now shows
workspace access feedback; unrelated 404/outage behavior is preserved. “Use
another account” now submits the existing CSRF-protected sign-out instead of
looping through sign-in. The synthetic session is signed out. Signed-out and
denied-access phone checks fit 390px, desktop fits 1280px, captured consoles are
clear and the viewport override is reset. No rollout/access permissions changed.

[Platform HANDOFF](../zigpaw-platform/HANDOFF.md) owns the source/environment
custody, exact normal-host checks and remaining journey/production limits.
No commit or push occurred in this continuation.

Partners is the workspace for vet clinics, groomers, boarding services, sitters,
shelters and other organizations serving pets. Consumers and Partners are the
two audience names. The repository remains `zigpaw-business`; released
`business-v1` and `clinical-v1` contracts, API paths, scopes, OAuth client IDs,
cookie names and storage namespaces keep their existing identifiers. The
Partners audience name does not imply enrollment in an optional commercial
partner program or grant listing, clinical or pet-data authority.

The ordinary local hostname is `partners.zigpaw.test`; the planned production
hostname is `partners.zigpaw.com`. This naming change does not establish a
production deployment or new provider capabilities. Dated checkpoints below
retain their original evidence and internal Business contract terminology.

## November 2 — coordinated contract publication

This release updates the released `business-v1` and `clinical-v1` schema
projections and their generated checksum bindings, and removes an unused Vite
example setting. The current contract files match their generated hashes and
the reviewed Platform release. The Business client remains API-only with
separate Business and clinical authority; it gains no domain database or
provider credentials and does not own the revised Platform rules.

Fresh November 2 verification passes **310 PHP tests / 2,157 assertions**,
**three JavaScript cases**, both contract-sync checks, Pint, configured static
analysis and the production build. Locked PHP and JavaScript security audits
are clear. The reviewed contracts,
locked inputs and installed dependency metadata matched that stage on November
2. These are the fresh local gates; publication outcome and any new browser results
belong to [Platform HANDOFF](../zigpaw-platform/HANDOFF.md). Provider/clinical
journey, external-delivery and production acceptance remain separate and open.

This checkpoint supersedes operational statements in older dated sections;
their original source, publication and verification scopes remain historical.


## Current audit and fulfilment status

For current audit/fulfilment status use [Platform HANDOFF](../zigpaw-platform/HANDOFF.md).
The security/CI checkpoint below describes that earlier revision, including its
dated operational status notes.


## Security/CI checkpoint — October 29 — installed; normal runtime accepted

This top checkpoint supersedes the dated historical sections below, including
their older “Current” headings.

The coordinated security/CI repair has zero Composer advisories in Platform/Admin/Business
and zero JavaScript advisories across all four repositories. Consumer's pinned
resolver patch removes only unused deepmerge; Root-accepted combined verification passes
4,508 cases / 172 files and the 416-file build, with all original case IDs retained.
Admin 717 / 70,420 plus UI32 and Business 310 / 2,157 pass their native checks.

G16 is Root-accepted: 5,633 tests / 1,400,968 assertions, with independent strict
restoration of 271 tables / 2,909 raw rows / six queues. Twelve source operations,
all three PHP vendor trees and Consumer's complete 416-file output are installed.
Native Node and closed filesystem installation are Root-accepted. The same
Consumer definition resumed as PID 21448; all four normal trusted TLS/hostname
readiness checks return 200. Bounded phone/desktop sign-in, PWA Refresh, order/care
reads and Cancel/focus checks pass with zero console findings and no new payment
or data edit.

Publication authorized; Git history, remote refs and workflow results establish its outcome.
The prior G15/width and publication records below remain dated evidence.
The Canada-only eight-hour test Admin renewal is approved but unapplied; paid
order `ZWO20261029ZAVV` still awaits packing, simulated dispatch and activation.

Business changes only its affected locked PHP dependencies in this repair;
its released API boundary and application behavior remain intact.

[Repair record and pending gates](../zigpaw-platform/docs/2026-10-29_SECURITY_CI_REPAIR.md).


## Current October 29 — coordinated audit publication

The founder authorized publication of the reviewed changes to the four existing
`boreanis/zigpaw-*` repositories. The normal Herd apps use the installed checkout
and address repairs. Platform passes 5,633 tests / 1,400,974 assertions; Consumer
passes 4,508 tests across 172 files, checks and the production build. The Sage
test purchase completed once at CAD 26.19; physical packing, simulated dispatch
and activation remain under audit. The same Canada-only test Admin has a fresh
eight-hour renewal approval; applying it does not change roles or security checks.

This release changes Business documentation only. Business code matches its
accepted 310-test / 2,157-assertion checkpoint; no fresh runtime gate is claimed
for this documentation-only update.

[Platform handoff](../zigpaw-platform/HANDOFF.md) owns the current evidence and
remaining checks. Git history and the publication receipt record push outcomes;
this local release does not establish production readiness.


## Historical October27 — coordinated audit checkpoint

Business application code and released contracts remain unchanged. This
continuation reverified **310 tests/2,157 assertions**, contract checks and the
nine-file production build; the normal Herd HTTPS readiness check passes with
certificate/hostname validation. This does not establish new provider/clinical
browser or external-delivery acceptance.

Platform's coordinated full gate passes5,329/779,330 and Consumer's installed
cold-entry followup passes4,323/168/build408. The separate saved-address and hosted
two-payment flow is private Platform/Consumer work in progress; no new Business
authority, database or provider credential is introduced. [The current handoff](../zigpaw-platform/HANDOFF.md)
owns exact source/runtime/native evidence and remaining work. **No commits or pushes.**

The prior prepared Business checkpoint was published as `6176aecb`; that historical
publication does not authorize another push.

> **Canonical source; dated local acceptance evidence is recorded in the Platform handoff.** This independent API-only
> Business client has no Platform/domain database and calls the unified
> Platform API backed by one canonical domain MySQL database. See the Platform
> [Data Architecture](https://github.com/boreanis/zigpaw-platform/blob/main/docs/14_DATA_ARCHITECTURE.md)
> and [Single-Database Implementation Plan](https://github.com/boreanis/zigpaw-platform/blob/main/docs/16_SINGLE_DATABASE_IMPLEMENTATION_PLAN.md). The Platform
> [handover](https://github.com/boreanis/zigpaw-platform/blob/main/docs/00_HANDOVER.md)
> records dated local checkpoints; the [session handoff](https://github.com/boreanis/zigpaw-platform/blob/main/HANDOFF.md)
> records the latest source and acceptance limits. Current runtime, affected
> browser acceptance and production readiness require their own verification.

`zigpaw-business` is the Partners workspace for every organization that serves pets. It is a single Laravel/Livewire BFF with the planned production origin `partners.zigpaw.com`; the workspace selects a category template instead of deploying separate vet, groomer, kennel, breeder, or shelter applications.

The browser receives only an opaque, host-only session and never receives platform access or refresh tokens.

## Provider templates

| Category | Template | Typical capabilities | Additional boundary |
| --- | --- | --- | --- |
| Veterinary clinic / hospital | `veterinary` | Organization profile, appointments, grant-scoped patients, clinical submissions | Separate `business_clinical` OAuth client; clinical scopes; live purpose-bound pet grant |
| Groomer / mobile pet wash | `grooming` / `mobile_service` | Services, availability and booking responses | Business OAuth client; confirmed appointment access |
| Kennel / boarding / pet sitter | `boarding` / `pet_sitting` | Services, booking windows and care handover context | Business OAuth client; confirmed appointment access |
| Breeder / shelter / rescue | `breeding` / `shelter` | Directory profile and released organization operations; pet-profile creation and family transfers are future targets | Business OAuth client; a template does not release a claim or transfer workflow |
| Trainer, retailer and future categories | `general` or reviewed template | Directory profile, offerings and bookings where released | Business OAuth client; category capabilities and release flags |

Insurance and other online products remain directory/affiliate resources, not Business provider templates. The category is data-driven by the platform provider taxonomy; one organization can manage multiple reviewed provider places and offerings.

```mermaid
flowchart LR
    User["Provider staff"] --> Workspace["partners.zigpaw.com<br/>one Partners workspace"]
    Workspace --> Registry["Provider template registry"]
    Registry --> Vet["Veterinary template"]
    Registry --> Care["Grooming, boarding,<br/>sitting and mobile-care"]
    Registry --> Transfer["Breeder, shelter and rescue<br/>future profile-transfer target"]
    Registry --> General["General, retail and future<br/>reviewed templates"]
    Workspace --> Management["Business OAuth client<br/>management scopes"]
    Vet --> Clinical["Separate clinical OAuth client<br/>clinical scopes only"]
    Management --> API["zigpaw-platform<br/>canonical API"]
    Clinical --> API
```

```mermaid
flowchart TD
    Booking["Confirmed appointment"] --> AppointmentGrant["Temporary view-only pet grant"]
    Owner["Pet owner"] --> DirectGrant["Owner-approved long-term grant"]
    DirectGrant --> ClinicalTemplate["Veterinary template"]
    AppointmentGrant --> ReadOnly["Provider appointment context<br/>time-bounded and view-only"]
    ClinicalTemplate --> Submission["Care submission"]
    Submission --> Review["Pending family review"]
    Review --> Profile["Owner accepts, edits or rejects"]
    Profile --> Pet["Canonical pet profile"]
```

## Boundary

- Planned production: `partners.zigpaw.com`.
- Local: `partners.zigpaw.test`.
- Identity: `auth.zigpaw.com` using Authorization Code, PKCE and confidential clients.
- Canonical API: `https://api.zigpaw.com`. Management and clinical requests
  use this fixed server-configured origin with separate OAuth clients, scopes,
  token stores, session endpoints and generated operation allowlists.
- Management audience: `/v1/business/*` with `business:*` scopes.
- Clinical audience: `/v1/business/clinical/*` with `clinical:read` and `clinical:submit` scopes.
- Organization context: every tenant request carries an explicit `X-Zigpaw-Organization-ID` selected from active memberships.
- Data ownership: the canonical `zigpaw-platform` platform owns organizations, provider listings, locations, bookings, agreements, partner programs, commission accruals, clinical grants, submissions, and opaque references to externally completed settlements. Zigpaw does not collect provider bank details or execute provider payouts in this phase. This repository owns presentation, browser sessions, and server-side OAuth token custody only.

The platform checks both token scope and the authenticated user's active organization membership before it returns data or accepts a write. Sign-out requests canonical token revocation and a signed identity-session termination, then always invalidates the local portal session even if the upstream service is unavailable. Do not add direct database access as a shortcut.

`auth.zigpaw.com` is the only identity and OAuth issuer. Authorization-code
exchange and refresh use its fixed server-configured token endpoint; browser
input cannot select an issuer or API origin.

Provider identity and commercial participation are intentionally separate. A business can claim and manage a listing without joining a referral program, and a commercial agreement never changes organic directory ranking.

Management and clinical sessions use different OAuth clients, token handles, scopes and cache entries even though both templates run here. Clinical methods in `PlatformApiClient` require `ClinicalPortalAccessTokenStore` explicitly; a management bearer cannot be passed to them accidentally.
Their selected organizations are separate too: management uses the host-local
`portal.organization_id` context; clinical uses `clinical_portal.organization_id`
and its matching display name. Clinical selection, organization changes, sign-out
and unauthorized-response cleanup preserve the management choice. Multiple
memberships require an explicit choice in each workspace; only the existing
authorized single-membership auto-selection remains. Management sign-out retains
its established whole-device BFF session invalidation and clears both contexts.
There is no fallback from clinical selection to the management key.
A 401 during clinical organization search or pagination ends only the clinical
session, clears its selected organization and stale chooser data, and renders
the secure sign-in entry. Transient lookup errors keep the chooser and clinical
credentials available for an explicit retry. Management credentials and selection
remain independent throughout this recovery.



## Deployment And Trust Topology

```mermaid
flowchart LR
    Browser["Partner staff browser"]

    subgraph BusinessOrigin["partners.zigpaw.com — independent deployment"]
        UI["Laravel + Livewire BFF<br/>HTML, Livewire requests and CSRF"]
        LocalState["Portal-only Redis state<br/>encrypted sessions, OAuth tokens, cache and jobs"]
        UI -->|"opaque session handle"| LocalState
    end

    Identity["auth.zigpaw.com<br/>Fortify + Passport"]
    API["api.zigpaw.com/v1/business/*<br/>canonical business API"]
    Platform["Platform policies, models, database, queues and provider adapters"]

    Browser -->|"same-origin HTTPS"| UI
    UI -->|"Authorization Code + PKCE<br/>confidential server exchange"| Identity
    UI -->|"server-held bearer token<br/>organization + request + idempotency headers"| API
    API --> Platform
```

There is no browser-facing copy of the canonical API and no database connection in this repository. The same-origin BFF surface is the Laravel/Livewire application itself. Ephemeral sessions, token handles, cache entries and jobs are namespaced in Redis; all migration and seed commands fail closed.

The production browser cookie is host-only, `Secure`, `HttpOnly`, `SameSite=Lax`, and encrypted. OAuth tokens are encrypted in the server-side cache behind a random session handle. The client secret and tokens are server-only. Production configuration must not use the deterministic local-development secret fallback.

Management mutations persist their retry key in the encrypted server session before
calling the API. If a write succeeds but the subsequent screen refresh fails, the
original key remains available for the same payload, organization and membership.
An opaque session-owned retry context survives OAuth session-ID regeneration;
logout invalidation removes it. Changed payloads or memberships cannot reuse an
unresolved request's key. This BFF behavior does not replace the Platform's durable
idempotency and provider-operation guarantees.

Clinical submission retries are additionally bound to the clinical token
handle, principal, membership, organization, grant and normalized payload.
Only the opaque key and payload fingerprint enter retry session state.
Unconfirmed responses retain that identity; definitive validation rejection
releases it for a corrected attempt. Starting another submission requires an
explicit confirmation after checking care history. Clinical sign-out clears its
token handle, organization context and pending retry state while preserving the
management session. Local cleanup still runs if revocation or cache locking
fails.

Clinical submission history restores the selected status, page and receipt row when staff return from a receipt. If a page disappears, the workspace requests the last remaining page once. History and receipt links can resume after clinical sign-in through a single-use handle. A continuation associated with a selected organisation requires that organisation again. Receipt timestamps include the time and timezone in both views.

Clinical patient cards label the API-provided date as `Access expires`. Missing
species or breed values show `No species or breed details available.`; they do
not imply that profile access was denied. Capability controls continue to use
only the Platform-returned grant capabilities.

```mermaid
sequenceDiagram
    actor User as Partner staff
    participant BFF as partners.zigpaw.com BFF
    participant Identity as auth.zigpaw.com
    participant API as api.zigpaw.com/v1

    User->>BFF: GET /auth/login
    BFF-->>User: Redirect with state and PKCE challenge
    User->>Identity: Authenticate and authorize business scopes
    Identity-->>User: Redirect to /auth/callback with code
    User->>BFF: Callback request
    BFF->>Identity: Exchange code with verifier and client secret
    Identity-->>BFF: Access and refresh tokens
    BFF->>BFF: Encrypt tokens and rotate portal session
    BFF->>API: GET /v1/business/organizations
    API-->>BFF: Active memberships and capabilities
    User->>BFF: Select organization or perform an action
    BFF->>API: Allowlisted request + X-Zigpaw-Organization-ID
    API->>API: Check client, scope, membership, capability and feature release
    API-->>BFF: Authorized resource or stable error
    BFF-->>User: Livewire response
```

## Workspace

The public referral application opens Partner sign-in with a fixed application intent. After the OAuth exchange, an eligible member lands in Partner programs. Choosing an organization preserves that destination and checks the selected membership. A person without an active workspace can open the public partnership enquiry. Staff invitations and booking continuations retain their own destinations.

The portal presents:

- managed provider listings and claim progress;
- service offerings and booking configuration;
- customer booking requests and provider responses;
- optional referral and distribution programs;
- read-only commission statements and disclosed agreements, with no bank or payout onboarding;
- role-scoped team access.

### UI ownership and responsive maintenance

This repository owns the presentation layer and keeps repeated UI contracts in shared
components. Clinical titled panel headings use
`resources/views/components/clinical/section-heading.blade.php`; its trailing
`meta` or `actions` slot renders directly beside the heading so existing layout
classes and responsive behavior remain stable. Add a new heading variant only
when this shared contract cannot represent the released design.

Standalone mobile controls target a 44px touch area in
`resources/css/business.css` while preserving the denser desktop treatment
where appropriate. Keep responsive changes CSS/component-driven and never move
authorization, feature release, clinical, booking, or workflow rules into the
browser.

Run the dependency-free sidebar behavior regression with `npm run test:js`;
run it alongside the hermetic PHP suite and `npm run build` for UI changes.

New behavior remains API-first: implement authorization, validation, resources, versioned routes and contract tests in `zigpaw-platform`, then consume it here. Never add direct access to the platform database.

## Commerce boundary

Commerce execution belongs to `zigpaw-platform`. This workspace does not
create Checkout Sessions, prices, coupons, promotion codes, subscriptions,
refunds, tax calculations, inventory reservations, fulfilment movements, or
payment-provider credentials. Product availability and any customer-facing
commerce totals are platform-owned API resources, not Business calculations.

The Partners workspace may only display platform-recorded partner-program
enrolments, referral commissions, and disclosed agreements through the
released Business contract. A referral application is a partner-program
workflow; it is not a payment, discount, tax, or stock operation. If a
provider-facing commercial workflow is needed later, add the policy, route,
resource, and contract in `zigpaw-platform` first, then consume the released
operation here.

## Current Capabilities

| Workspace area | Implemented operations | Platform enforcement |
| --- | --- | --- |
| Organization context | List active organizations, switch context, and load organization-scoped identity/capabilities. | First-party Business client, OAuth scopes, active membership, explicit organization header. |
| Business profile | Read and update the organization's confirmed business profile. | `organization.manage` capability and platform validation/audit. |
| Locations and claims | View managed providers and claim history, discover claimable providers, submit claims, and edit an authorized provider/place. | Provider-link authority, `providers.manage`, claim validation, and feature state. |
| Services | List, create, update, and retire offerings for an authorized provider link. | Provider ownership, granular write scope/capability, validation, and idempotency. |
| Booking setup and requests | Configure booking availability and respond to customer requests when the booking feature is released for the organization. | `booking_requests` release flag, booking capability, state machine, organization ownership, and idempotency. |
| Partner programs | Browse available programs and apply for optional participation. | Program capability, eligibility, disclosure, and enrollment state. |
| Revenue | Read agreements, commission entries, and financial summaries. | Read-only financial scope and organization ownership; no payment or payout action exists here. |
| Team | Invite staff, preview the named workspace/role and explicitly accept an emailed invitation after normal sign-in, resend invitations, change roles, and revoke membership within the caller's authority. | `team.manage`, role ceiling, active membership, validation, and audit. |

Navigation is derived from API-provided capabilities and release state. Hiding an item in Livewire is presentation only; the platform must independently reject every unauthorized request.

## Explicitly Out Of Scope

- Provider bank details, identity/KYB collection, payment processing, settlement, and payout initiation.
- Consumer billing, Finder/recovery, tag, or unrestricted pet data.
- Unrestricted clinical records. The veterinary template receives only the minimum fields authorized by an active provider grant through the dedicated clinical API audience.
- Organic directory ranking changes in exchange for an agreement. Sponsored placements remain separately labeled platform data.
- Local copies of platform models, authorization rules, provider credentials, or business records.
- A compatibility path to a removed historical partner or veterinary portal implementation.

## Setup

Install PHP 8.6 with the Intl extension on every web and worker host. Run `composer check-platform-reqs` before serving the workspace. Revenue cards display the currency once, with each exact minor-unit amount.

The lockfiles use PHP 8.6, Laravel 13.46.0, Livewire 4.4.12, PHPUnit 13.5.2,
Vite 8.4.2, Laravel Vite Plugin 3.2.1 and Tailwind CSS 4.3.5. CI pins Node
26.15.0 LTS and npm 12.2.3. Node 24.22.3 and later 24.x releases are also
supported by the manifest. Install the reviewed
locks; framework upgrades do not authorize a Business database or migrations.

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
php artisan business:sync-contracts /absolute/path/to/business-v1.json /absolute/path/to/clinical-v1.json
npm run build
```

Configure the management client with `PLATFORM_API_URL`, `PLATFORM_AUTH_URL`,
`PLATFORM_OAUTH_CLIENT_ID`, `PLATFORM_OAUTH_CLIENT_SECRET`, and
`PLATFORM_OAUTH_REDIRECT_URI`. Configure the clinical client separately with
`PLATFORM_CLINICAL_OAUTH_CLIENT_ID`,
`PLATFORM_CLINICAL_OAUTH_CLIENT_SECRET`, `PLATFORM_CLINICAL_OAUTH_SCOPES`, and
`PLATFORM_CLINICAL_OAUTH_REDIRECT_URI`. The callbacks are explicitly
allowlisted on their matching platform clients; secrets remain server-only.

For local Herd HTTPS requests, set the existing `PLATFORM_CA_BUNDLE_PATH` to a
readable trusted Herd CA bundle so PHP streaming requests can verify the local
certificate. Keep certificate verification enabled; never replace this with
`verify => false` or another verification bypass. Production uses its
deployment trust store and does not use a local Herd CA path.

The planned canonical production callbacks are
`https://partners.zigpaw.com/auth/callback` and
`https://partners.zigpaw.com/clinical/auth/callback`; local development uses the
matching `partners.zigpaw.test` paths. Staging expects
`partners.staging.zigpaw.app` with the same two callback paths. Replace the
previous callback origins on the existing matching Platform clients before
runtime acceptance; do not add old-host aliases or rotate client IDs/secrets
for this rename. Never derive either callback or a post-login destination from
an untrusted request host. Keep `SESSION_DOMAIN` empty so the
`__Host-zigpaw-business-session` cookie cannot escape this host.

Framework references checked November 19, 2026 against the installed Laravel
13.38.0 boundary: [configuration and cache lifecycle](https://laravel.com/docs/13.x/configuration),
[request host handling](https://laravel.com/docs/13.x/requests#configuring-trusted-hosts),
and [Passport callback matching](https://laravel.com/docs/13.x/passport#requesting-tokens).
The fixed origin/callback allowlist remains enforced by this BFF; deployment
configuration and the matching issuer registrations must agree.

Use the ordinary secured `partners.zigpaw.test` host for production-shaped
local browser acceptance. Retired `qa-*` hosts are not acceptance destinations.
Existing explicit staged-mode fixtures retain their isolated test meaning; they
do not provision or authorize a live alias. Complete normal management and
clinical OAuth, then record the actual responsive/browser run and its limits in
the Platform handoff.

The Platform Dusk test `CanonicalBusinessWorkspaceSmokeTest::test_partner_can_respond_to_an_exact_booking_and_search_private_patients_on_phone_and_desktop` exercises both OAuth sessions with synthetic records at 390 × 844 and 1440 × 1000. It verifies a persisted booking decision, keyboard focus on return to the queue, and patient filtering without the search term appearing in the URL.

The former standalone veterinary portal is consolidated here as the
category-aware clinical template. Management and clinical traffic share this
Partners deployment and encrypted host-only browser session container, while
retaining separate OAuth clients, callback paths, scope sets, token handles,
encrypted cache entries, API route allowlists and sign-out endpoints. Browser
form navigation permits this host and only the canonical identity origin after
its configured app/API/auth/callback/session tuple passes the existing safety
policy. This permits the signed identity-session redirect after a normal CSRF
protected logout POST; malformed or unapproved configuration keeps the CSP
self-only. The existing signed logout URL checks, scopes and token isolation
remain unchanged. See
[`docs/CLINICAL_CONSOLIDATION.md`](docs/CLINICAL_CONSOLIDATION.md) for the
historical capability boundary and retirement checklist.

Redis is the default session, cache and queue backend so encrypted token custody, refresh locking, and multi-instance behavior remain consistent. Business cookie names, Redis prefixes, encryption keys, token handles, and session records must not be shared with any other Zigpaw host. Do not add a database connection to this BFF.

## Verification

Framework error responses use the shared `x-business.error-page` primitive and
status-specific copy for 403, 404, 419, 429, 500, 502, 503, and 504. Recovery
links are session-aware and remain safe for failed form submissions. A generic
401 page is intentionally not registered: Business authentication is an OAuth
redirect flow, so an unauthenticated request must return to `/auth/login`
instead of presenting a second, conflicting recovery surface.

```bash
php artisan test --compact
composer analyse
vendor/bin/pint --dirty --format agent
npm run build
composer audit --locked --no-interaction
npm audit --audit-level=high
```

| Gate | Command or check | What it proves |
| --- | --- | --- |
| Behavior | `php artisan test --compact` | OAuth state/PKCE, token custody and refresh, capability/feature navigation, organization isolation, writes, pagination, errors, and operational boundaries. |
| Static contract | `composer analyse` | PHP/Larastan types agree across the portal and platform transport; CI supplies a disposable testing key and a 1 GB PHPStan memory budget, never a deployed credential. |
| Style | `vendor/bin/pint --test` in CI | Committed PHP follows the repository format without a mutating CI pass. |
| Production assets | `npm run build` | The independently namespaced Business CSS/JavaScript bundle compiles. |
| Contract drift | `php artisan business:sync-contracts contracts/business-v1.json contracts/clinical-v1.json --check` | The copied Business/Clinical contracts and generated BFF route allowlist match. |
| Supply chain | `composer audit --locked --no-interaction` and `npm audit --audit-level=high` | Locked PHP and npm dependencies have no silently accepted high-severity advisory. |
| Runtime boundary | `/health`, `/health/ready`, and browser OAuth smoke | The portal, local store, safe OAuth configuration, identity handoff, canonical API, and sign-out/revocation path are production-shaped. |
| Repository hygiene | CI Gitleaks history scan | Server-only client secrets and OAuth tokens were not committed. |

The CI release gate runs install, dependency audits, Pint check, Larastan, production asset build, the full PHPUnit suite, and a separate full-history secret scan. A UI-only pass is insufficient: the corresponding platform API contract and its authorization/contract tests must pass before this portal is deployable.

PHPUnit supplies a disposable encryption key and explicit local Business, API and identity origins, and rejects unmocked HTTP requests. Tests must supply explicit fake API responses and must never depend on a developer's `.env` or contact a live platform/provider.

CI builds the production Vite assets before the portal test step. This is
intentional: the shared error-page responses render through the real manifest in
a clean checkout rather than falling back to a test-only asset stub.

The August 16, 2026 checkpoint passed **29 PHPUnit tests / 111 assertions**, Larastan, Pint, the production Vite build, Composer/npm audits, and browser verification of the OAuth handoff and rejection of a customer without Business authority. Treat that as evidence for the reviewed revision, not a substitute for rerunning the gates.

## Release Rules

1. Implement the canonical `/v1/business/*` or `/v1/business/clinical/*` operation, policy, Form Request, Resource, scope/capability mapping, idempotency/audit behavior, and contract tests in `zigpaw-platform` first.
2. Confirm the operation is present in the reviewed Business or clinical OpenAPI audience bundle and approved for the intended release phase.
3. Sync the released contracts, then add only the generated-allowlist server-side transport and Livewire experience needed for that operation. Do not proxy arbitrary URLs.
4. Pass both repositories' release gates and a production-host OAuth/browser smoke test.
5. Deploy the canonical API before this client and retain independently versioned Business assets and rollback artifacts.

Canonical platform decisions:

- [Architecture](https://github.com/boreanis/zigpaw-platform/blob/main/docs/09_ARCHITECTURE.md)
- [Production delivery](https://github.com/boreanis/zigpaw-platform/blob/main/docs/10_DEPLOYMENT_PRODUCTION.md)
- [Provider integrations](https://github.com/boreanis/zigpaw-platform/blob/main/docs/11_PROVIDER_INTEGRATIONS.md)
- [Business strategy](https://github.com/boreanis/zigpaw-platform/blob/main/docs/01_BUSINESS_STRATEGY.md)

### Team invitation recovery boundary

The emailed invitation entry immediately removes its token query before sign-in or rendering. A read-only private API preview, available only to the verified intended recipient under current Business rollout, supplies the workspace name and role. Joining requires an explicit CSRF-protected POST; GET never accepts. The exact displayed role is required and checked under the canonical membership lock.

The BFF keeps at most three invitation continuations for 30 minutes in its encrypted host-local session. Tokens never enter rendered forms, browser storage, flashed input or logs. The bounded named confirmation snapshot and immutable token/expected-role operation identity support explicit same-request recovery after an uncertain response; a retry reaches the existing idempotent acceptance even if membership is already active. Changed sign-in, expired continuation or changed role fails closed and requires review; there is no automatic acceptance after OAuth. Clinical authentication and selection are independent.

Invitation responses preserve `Referrer-Policy: no-referrer`, and persistent application logs scrub invitation secrets. Deployment must separately redact token query values on the initial emailed GET from ingress/access logs; application redaction cannot sanitize an upstream proxy log. These source safeguards do not establish staged-browser, email-delivery or production acceptance.
