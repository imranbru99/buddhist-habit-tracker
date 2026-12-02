# Silahabit

Silahabit checks one training you are keeping today, and names the moment it was broken if it was.

![List in Silahabit](docs/screenshots/list.svg)

![Form in Silahabit](docs/screenshots/form.svg)

![Pocket view of Silahabit](docs/screenshots/pocket.svg)

Silahabit is a Buddhism desk for **Buddhist Habit Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Habits** and **Circle**.

## Why it exists now

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Silahabit, that week is not a banner. You open **Habits** and write **Training** while the date is still true. Silahabit checks one training you are keeping today, and names the moment it was broken if it was.

## Pictures

The three pictures are this product. The list shows saved habits rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Training | `training_name` | string | written by the steward |
| Day | `checked_on` | date | written by the steward |
| Kept | `kept` | bool | written by the steward |
| Precept | `precept` | select | harm, taking, speech, intoxication, livelihood, custom |
| Streak | `streak` | int | written by the steward |
| Broke | `broke` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Training.** On the Habits form this is the string a steward fills for Silahabit. A saved example from the seeder looks like: Training 1.

**Day.** On the Habits form this is the date a steward fills for Silahabit. A saved example from the seeder looks like: 2026-12-02.

**Kept.** On the Habits form this is the bool a steward fills for Silahabit. A saved example from the seeder looks like: yes.

**Precept.** On the Habits form this is the select a steward fills for Silahabit. A saved example from the seeder looks like: harm.

**Streak.** On the Habits form this is the int a steward fills for Silahabit. A saved example from the seeder looks like: 3.

**Broke.** On the Habits form this is the bool a steward fills for Silahabit. A saved example from the seeder looks like: yes.

**Note.** On the Habits form this is the text a steward fills for Silahabit. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Training | Day | Kept | Precept | Streak | Broke | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Training 1 | 2026-12-02 | yes | harm | 3 | yes | Notes for note on record 1. |
| Training 2 | 2026-12-03 | no | taking | 7 | no | Notes for note on record 2. |
| Training 3 | 2026-12-04 | yes | speech | 11 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Habits can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts habits rows and circle.
3. Open **Habits**. Edit a seeded row or create one.
4. Fill Training, Day, Kept, Precept, Streak, Broke, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## What it will not decide

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Silahabit does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `sila_checks` when a household asks for its own copy.
- Remind stewards the day before a dated **Day** falls due.
- Let two people edit the same Silahabit row without overwriting each other’s last note.
- Keep a weekly digest that lists open habits rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

