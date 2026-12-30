<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Storage & Backup for Paymenter"></p>

# HiTechCloud Storage & Backup for Paymenter: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Paymenter extension for HiTechCloud Storage & Backup: paid invoice in, service out.

Download: [PowerPoint](hitechcloud-paymenter-storage-en.pptx) · [PDF](hitechcloud-paymenter-storage-en.pdf)

## Object storage and backup under your own brand

| Before | With this project |
| --- | --- |
| Storage plans are created by hand and S3 keys sent by email | createServer places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry after a failed payment only pays the open invoice |
| Customers ask support for S3 keys and new buckets | Status, due date, domain and IP appear as fields on the service page |
| The panel says suspended while the service keeps running unnoticed | The note or error states that the service is still running and billed |

## What the Paymenter extension does

<img src="images/features-en.png" alt="Order on first payment; HiTechCloud tab; Renewal on paid invoice; Suspension without pretending; Import from artisan; Upgrade and terminate">

## From paid invoice to usable storage

<img src="images/flow-en.png" alt="First invoice paid → Order and payment → Storage ready → Renewal invoice paid">

## What ships in the extension

| Part | What it does |
| --- | --- |
| HiTechCloudStorage.php | Extension class of this group, built on BaseServer |
| lib/ (release zip) | hitechcloud-paymenter-core, the reseller engine and the PHP SDK with their own autoloader |
| hitechcloud:import | Artisan command: markup, rounding, currency rate, publish and dry run |
| RenewalListener | Core listener on Invoice\Paid that renews the service |

## Install on Paymenter

1. Extract the release zip into extensions/Servers/
2. Admin, Servers, New: pick the extension, OTE sandbox and token
3. Run hitechcloud:import with --dry-run, then for real

```bash
cd /path/to/paymenter
unzip hitechcloud-paymenter-storage-vX.Y.Z.zip \
  -d extensions/Servers/

# Admin > Servers > New, then:
php artisan hitechcloud:import storage \
  --server=<server id> \
  --markup=1.2 --rounding=1000 \
  --currency=VND --dry-run
```

## Check these before you sell

- **Tested in Paymenter 1.6.1 with OTE.** Import, order, renewal, package change and termination ran end to end. Not verified on production
- **Fixed billing periods.** Plans must use 1, 3 or 6 months or 1 to 5 years; other periods are refused before ordering
- **Requirements.** Paymenter 1.6+, PHP 8.3+, a HiTechCloud account with a personal token and enough credit
- **No suspend in the API.** The HiTechCloud service keeps running and stays billed to you, even when Paymenter shows it as suspended

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-paymenter-storage-en.pdf)
