# Brookroyd Garage — classic site preview

A static preview of Brookroyd Garage's original website design, rebuilt with the current 11-car stock and the agreed copy fixes.

- Preview: https://dealersales.github.io/brookroydgarage-classic/
- Source design: `customer-websites/brookroydGarages` in `onlinewebst-ship-it/dsc-websites`
- Status: preview only, `noindex,nofollow`, `robots.txt` disallow

## What is different from the old live site

- Stock is the dealer's own 11 cars, not the shared `did=4002` demo feed.
- Removed free courtesy cars, free collection and the MOT discount wording.
- Short warranty page (3 month / 3,000 mile).
- Finance page has no APR until the rate and lender wording are confirmed; it states we are a credit broker, not a lender.
- One contact form (contact page and vehicle enquiry), not a form on every page.
- Real forecourt/stock photos instead of generic stock imagery.
- Removed the "Used Vans" tile because there are no vans in stock.

## Rebuild

The static export is generated from the PHP source with `cache/scratch/brook-classic-export.py` in the DSC profile.
