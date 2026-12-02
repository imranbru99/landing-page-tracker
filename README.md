# Landlog

Landlog tracks a page, the offer, the visits, and the signups.

![List of Landing Page Tracker records in Landlog](docs/screenshots/list.svg)

![New Pages form in Landlog](docs/screenshots/form.svg)

![Pocket view of Landlog](docs/screenshots/pocket.svg)

Landlog is the Landing Page Tracker for a person in Dhaka. The only working list in the admin is **Pages**. Records live in `landing_pages`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Landlog when they need page written down before the day moves on. Landlog tracks a page, the offer, the visits, and the signups. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Pages, and add a row. Each row is one landing page tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Landlog screens, not a shared mock. The list shows saved rows. The form shows a new pages entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Page, Offer, Visits, Signups.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Page | `page` | string | free value |
| Offer | `offer` | string | free value |
| Visits | `visits` | int | free value |
| Signups | `signups` | int | free value |

- **Page** (`page`) is the string a person fills when they are working in Landlog. On the Pages screen it is not optional decoration. Example: Page 1.
- **Offer** (`offer`) is the string a person fills when they are working in Landlog. On the Pages screen it is not optional decoration. Example: Offer 1.
- **Visits** (`visits`) is the int a person fills when they are working in Landlog. On the Pages screen it is not optional decoration. Example: 3.
- **Signups** (`signups`) is the int a person fills when they are working in Landlog. On the Pages screen it is not optional decoration. Example: 3.

## A worked week

| Page | Offer | Visits | Signups |
| --- | --- | --- | --- |
| Page 1 | Offer 1 | 3 | 3 |
| Page 2 | Offer 2 | 7 | 7 |
| Page 3 | Offer 3 | 11 | 11 |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many pages rows exist.
3. Open **Pages**.
4. Create a row. Start with **Page**.
5. Fill Offer, Visits, Signups.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Landlog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on landing page tracker.

## Road ahead

- Export the `landing_pages` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Offer** falls due.
- Let two people share one Landlog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open pages rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

