# Ownwiki

Ownwiki is a personal page with a slug, a summary, and the source you trust.

![List of Knowledge Base Personal records in Ownwiki](docs/screenshots/list.svg)

![New Wiki form in Ownwiki](docs/screenshots/form.svg)

![Pocket view of Ownwiki](docs/screenshots/pocket.svg)

Ownwiki is the Knowledge Base Personal for a person in Edinburgh. The only working list in the admin is **Wiki**. Records live in `wiki_notes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Ownwiki when they need title written down before the day moves on. Ownwiki is a personal page with a slug, a summary, and the source you trust. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Wiki, and add a row. Each row is one knowledge base personal entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Ownwiki screens, not a shared mock. The list shows saved rows. The form shows a new wiki entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Title, Page key, Summary, Source.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `title` | string | free value |
| Page key | `slug_key` | string | free value |
| Summary | `summary` | text | free value |
| Source | `source` | string | free value |
| Trusted | `trusted` | bool | free value |

- **Title** (`title`) is the string a person fills when they are working in Ownwiki. On the Wiki screen it is not optional decoration. Example: Title 1.
- **Page key** (`slug_key`) is the string a person fills when they are working in Ownwiki. On the Wiki screen it is not optional decoration. Example: Page key 1.
- **Summary** (`summary`) is the text a person fills when they are working in Ownwiki. On the Wiki screen it is not optional decoration. Example: Notes for summary on record 1..
- **Source** (`source`) is the string a person fills when they are working in Ownwiki. On the Wiki screen it is not optional decoration. Example: Source 1.
- **Trusted** (`trusted`) is the bool a person fills when they are working in Ownwiki. On the Wiki screen it is not optional decoration. Example: yes.

## A worked week

| Title | Page key | Summary | Source | Trusted |
| --- | --- | --- | --- | --- |
| Title 1 | Page key 1 | Notes for summary on record 1. | Source 1 | yes |
| Title 2 | Page key 2 | Notes for summary on record 2. | Source 2 | no |
| Title 3 | Page key 3 | Notes for summary on record 3. | Source 3 | yes |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many wiki rows exist.
3. Open **Wiki**.
4. Create a row. Start with **Title**.
5. Fill Page key, Summary, Source, Trusted.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Ownwiki does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on knowledge base personal.

## Road ahead

- Export the `wiki_notes` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Page key** falls due.
- Let two people share one Ownwiki login without overwriting each other's last edit.
- Add a quiet weekly email that lists open wiki rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

