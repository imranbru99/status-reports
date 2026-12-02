# Statusnote

Statusnote is a project status: done, next, and blocked, for one week.

![List of Status Reports records in Statusnote](docs/screenshots/list.svg)

![New Status form in Statusnote](docs/screenshots/form.svg)

![Pocket view of Statusnote](docs/screenshots/pocket.svg)

Statusnote is the Status Reports for a person in Lisbon. The only working list in the admin is **Status**. Records live in `status_reports`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Statusnote when they need project written down before the day moves on. Statusnote is a project status: done, next, and blocked, for one week. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Status, and add a row. Each row is one status reports entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Statusnote screens, not a shared mock. The list shows saved rows. The form shows a new status entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Project, Week, Done, Next.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Project | `project` | string | free value |
| Week | `week_of` | date | free value |
| Done | `done` | text | free value |
| Next | `next` | text | free value |
| Blocked | `blocked` | text | free value |

- **Project** (`project`) is the string a person fills when they are working in Statusnote. On the Status screen it is not optional decoration. Example: Project 1.
- **Week** (`week_of`) is the date a person fills when they are working in Statusnote. On the Status screen it is not optional decoration. Example: 2026-12-02.
- **Done** (`done`) is the text a person fills when they are working in Statusnote. On the Status screen it is not optional decoration. Example: Notes for done on record 1..
- **Next** (`next`) is the text a person fills when they are working in Statusnote. On the Status screen it is not optional decoration. Example: Notes for next on record 1..
- **Blocked** (`blocked`) is the text a person fills when they are working in Statusnote. On the Status screen it is not optional decoration. Example: Notes for blocked on record 1..

## A worked week

| Project | Week | Done | Next | Blocked |
| --- | --- | --- | --- | --- |
| Project 1 | 2026-12-02 | Notes for done on record 1. | Notes for next on record 1. | Notes for blocked on record 1. |
| Project 2 | 2026-12-03 | Notes for done on record 2. | Notes for next on record 2. | Notes for blocked on record 2. |
| Project 3 | 2026-12-04 | Notes for done on record 3. | Notes for next on record 3. | Notes for blocked on record 3. |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many status rows exist.
3. Open **Status**.
4. Create a row. Start with **Project**.
5. Fill Week, Done, Next, Blocked.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Statusnote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on status reports.

## Road ahead

- Export the `status_reports` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Week** falls due.
- Let two people share one Statusnote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open status rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

