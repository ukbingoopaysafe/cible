# Stage 6: Comprehension Test

## What this proposes

Each rental request should cover either property or car service. A customer who needs both would have two independent request rows linked to the same customer profile, each with its own owner, follow-up, activity history, status, outcome, and closure. Car requests would gain structured fields and a car stage, while fleet management and reservations remain out of scope.

## How the existing system works, per this document

The earlier design allowed a single rental request to cover property, car, or both, so both services could share one lifecycle even when their work had different results. The design describes an existing `rental_requests` table, `RentalRequest` model, and Filament resource linked to `RentalCustomer`. Customer identity and phone details live on the customer record; contact and lifecycle details live on each request.

## Findings

### Major — migration state after apply is incomplete

**Affected scope:** `Detailed Implementation Plan`, “Before changing the candidate migration”.

The rollout instructions cover an unapplied migration and an applied migration with combined rows, but not an applied migration with no combined rows. The file table also says never to rewrite an applied migration, so the next step for that case is unclear.

### Major — final car-stage and outcome pairs are unspecified

**Affected scope:** `Detailed Implementation Plan`, `RequestService.php` row: “final car-stage/outcome matching”.

The plan requires matching final car stages to outcomes but gives no valid stage/outcome pairs or reference. An implementer cannot determine the validation rule.

### Major — combined-row conversion does not map all data

**Affected scope:** `Detailed Implementation Plan`, conditional conversion paragraph.

The instructions do not say how to transfer car-specific fields or handle shared owner, status, follow-up, activities, outcome, and close reason when splitting a combined row into property and car rows.

### Nit — resale export target is not identified

**Affected scope:** `Verification Plan`, “resale export isolation”.

“Resale exports” is not defined or tied to an export file in this document, so the intended test target is unclear.

### Nit — canonical design link is not identified

**Affected scope:** Target-file rows for `docs/designs/car-rental-requests.md` and `docs/designs/README.md`.

The plan says to link to the finalized design but does not name its path or title, leaving the destination unspecified.

### Nit — rollout-data claim has an ambiguous owner

**Affected scope:** Conditional conversion paragraph.

“The owner reports no historical car requests” could refer to a request owner or the person responsible for the rollout, and gives no source for the claim used to frame migration expectations.

## Read Completion

The reviewer read only the comprehension persona and the target design document, as required for this stage.
