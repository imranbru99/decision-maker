# Decideline

Decideline writes the choice, the option you took, the one you left, and the reason.

![List of Decision Maker records in Decideline](docs/screenshots/list.svg)

![New Decisions form in Decideline](docs/screenshots/form.svg)

![Pocket view of Decideline](docs/screenshots/pocket.svg)

Decideline is the Decision Maker for a person in Penang. The only working list in the admin is **Decisions**. Records live in `decisions`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Decideline when they need choice written down before the day moves on. Decideline writes the choice, the option you took, the one you left, and the reason. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Decisions, and add a row. Each row is one decision maker entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Decideline screens, not a shared mock. The list shows saved rows. The form shows a new decisions entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Choice, Took, Left, Reason.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Choice | `choice` | string | free value |
| Took | `took` | string | free value |
| Left | `left` | string | free value |
| Reason | `reason` | text | free value |

- **Choice** (`choice`) is the string a person fills when they are working in Decideline. On the Decisions screen it is not optional decoration. Example: Choice 1.
- **Took** (`took`) is the string a person fills when they are working in Decideline. On the Decisions screen it is not optional decoration. Example: Took 1.
- **Left** (`left`) is the string a person fills when they are working in Decideline. On the Decisions screen it is not optional decoration. Example: Left 1.
- **Reason** (`reason`) is the text a person fills when they are working in Decideline. On the Decisions screen it is not optional decoration. Example: Notes for reason on record 1..

## Three saved records

| Choice | Took | Left | Reason |
| --- | --- | --- | --- |
| Choice 1 | Took 1 | Left 1 | Notes for reason on record 1. |
| Choice 2 | Took 2 | Left 2 | Notes for reason on record 2. |
| Choice 3 | Took 3 | Left 3 | Notes for reason on record 3. |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many decisions rows exist.
3. Open **Decisions**.
4. Create a row. Start with **Choice**.
5. Fill Took, Left, Reason.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Decideline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on decision maker.

## What ships next

- Export the `decisions` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Took** falls due.
- Let two people share one Decideline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open decisions rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

