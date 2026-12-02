# Malabead

Malabead times one mala, the mantra, the bead count, and the thought that broke the count.

![List in Malabead](docs/screenshots/list.svg)

![Form in Malabead](docs/screenshots/form.svg)

![Pocket view of Malabead](docs/screenshots/pocket.svg)

Malabead is a Hinduism desk for **Mantra Timer**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Timer** and **Families**.

## Why it exists now

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Malabead, that week is not a banner. You open **Timer** and write **Mantra** while the date is still true. Malabead times one mala, the mantra, the bead count, and the thought that broke the count.

## Pictures

The three pictures are this product. The list shows saved timer rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Mantra | `mantra_name` | string | written by the steward |
| Date | `sat_on` | date | written by the steward |
| Beads | `bead_count` | int | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Count broke | `broken` | bool | written by the steward |
| Place | `place_name` | string | written by the steward |
| What broke it | `note` | text | written by the steward |

**Mantra.** On the Timer form this is the string a steward fills for Malabead. A saved example from the seeder looks like: Mantra 1.

**Date.** On the Timer form this is the date a steward fills for Malabead. A saved example from the seeder looks like: 2026-12-02.

**Beads.** On the Timer form this is the int a steward fills for Malabead. A saved example from the seeder looks like: 3.

**Minutes.** On the Timer form this is the int a steward fills for Malabead. A saved example from the seeder looks like: 3.

**Count broke.** On the Timer form this is the bool a steward fills for Malabead. A saved example from the seeder looks like: yes.

**Place.** On the Timer form this is the string a steward fills for Malabead. A saved example from the seeder looks like: Place 1.

**What broke it.** On the Timer form this is the text a steward fills for Malabead. A saved example from the seeder looks like: Notes for what broke it on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Mantra | Date | Beads | Minutes | Count broke | Place | What broke it |
| --- | --- | --- | --- | --- | --- | --- |
| Mantra 1 | 2026-12-02 | 3 | 3 | yes | Place 1 | Notes for what broke it on record 1. |
| Mantra 2 | 2026-12-03 | 7 | 7 | no | Place 2 | Notes for what broke it on record 2. |
| Mantra 3 | 2026-12-04 | 11 | 11 | yes | Place 3 | Notes for what broke it on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Timer can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts timer rows and families.
3. Open **Timer**. Edit a seeded row or create one.
4. Fill Mantra, Date, Beads, Minutes, Count broke, Place, What broke it.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Malabead does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `mala_sits` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Malabead row without overwriting each other’s last note.
- Keep a weekly digest that lists open timer rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

