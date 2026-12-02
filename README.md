# Shastrapage

Shastrapage sets two renderings of one shloka side by side and saves the difference you will mention in class.

![List in Shastrapage](docs/screenshots/list.svg)

![Form in Shastrapage](docs/screenshots/form.svg)

![Pocket view of Shastrapage](docs/screenshots/pocket.svg)

Shastrapage is a Hinduism desk for **Sacred Text Compare**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Compare** and **Families**.

## Why it exists now

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Shastrapage, that week is not a banner. You open **Compare** and write **Shloka** while the date is still true. Shastrapage sets two renderings of one shloka side by side and saves the difference you will mention in class.

## Pictures

The three pictures are this product. The list shows saved compare rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Shloka | `shloka_ref` | string | written by the steward |
| First rendering | `first_by` | string | written by the steward |
| Second rendering | `second_by` | string | written by the steward |
| Compared | `compared_on` | date | written by the steward |
| Difference | `difference` | string | written by the steward |
| Teach | `teach` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Shloka.** On the Compare form this is the string a steward fills for Shastrapage. A saved example from the seeder looks like: Shloka 1.

**First rendering.** On the Compare form this is the string a steward fills for Shastrapage. A saved example from the seeder looks like: First rendering 1.

**Second rendering.** On the Compare form this is the string a steward fills for Shastrapage. A saved example from the seeder looks like: Second rendering 1.

**Compared.** On the Compare form this is the date a steward fills for Shastrapage. A saved example from the seeder looks like: 2026-12-02.

**Difference.** On the Compare form this is the string a steward fills for Shastrapage. A saved example from the seeder looks like: Difference 1.

**Teach.** On the Compare form this is the bool a steward fills for Shastrapage. A saved example from the seeder looks like: yes.

**Note.** On the Compare form this is the text a steward fills for Shastrapage. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Shloka | First rendering | Second rendering | Compared | Difference | Teach | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Shloka 1 | First rendering 1 | Second rendering 1 | 2026-12-02 | Difference 1 | yes | Notes for note on record 1. |
| Shloka 2 | First rendering 2 | Second rendering 2 | 2026-12-03 | Difference 2 | no | Notes for note on record 2. |
| Shloka 3 | First rendering 3 | Second rendering 3 | 2026-12-04 | Difference 3 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Compare can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts compare rows and families.
3. Open **Compare**. Edit a seeded row or create one.
4. Fill Shloka, First rendering, Second rendering, Compared, Difference, Teach, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Shastrapage does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `shastra_pairs` when a household asks for its own copy.
- Remind stewards the day before a dated **First rendering** falls due.
- Let two people edit the same Shastrapage row without overwriting each other’s last note.
- Keep a weekly digest that lists open compare rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

