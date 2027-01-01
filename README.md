# Car Tower: Car Rental Website in PHP

A car rental website with PHP and MySQL. The cars live in a parking tower. Tap one and the lift fetches it, brings it down and drives it out to you. Then drag across the days you want and book.

## Features

**For customers**

- A working tower: every car in the database gets its own bay
- A calendar that crosses out days that are already booked
- Pay by turning the key. It is a demo, so no card is asked for and no money moves
- Your trips, where each car drives along from Held to Paid, Ready and Returned
- Feedback to the desk

**For the desk (admin)**

- A three-week board with every booking on it: approve, take the car back or cancel
- Add a car by choosing its shape and paint, and see it drawn as you go
- Customers and their feedback

## How it works

```mermaid
flowchart TD
    V[Visitor taps a car] --> D[Drags across free days]
    D --> L{Logged in?}
    L -- No --> S[Log in or sign up]
    S --> B
    L -- Yes --> B[book.php: pickup and destination]
    B --> C{Still free?}
    C -- No --> V
    C -- Yes --> P[pay.php: turn the key]
    P --> W[Waiting for the desk]
    W --> A[Admin approves]
    A --> R[Car comes back: returned]
```

## Libraries

None to install. It uses PHP 8.2 or newer with `mysqli`, and MySQL or MariaDB. [XAMPP](https://www.apachefriends.org) has all of it. The fonts, Krona One and Outfit, are in `assets/fonts/`.

## Before you run it

- **Import the database.** Load `database/carproject.sql` into a database called `carproject`. Do it again if you used an older version, because the tables are new.
- **Make the first admin.** Open `setup.php` straight after the import. It closes itself once an admin exists.
- **Old accounts don't carry over.** Customers sign up again.

## Start the project

1. Install XAMPP and start **Apache** and **MySQL**.
2. Put the code in XAMPP's `htdocs` folder:

   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/malharshah04/car-rental-website-php.git
   ```

3. Create the database:
   1. Open http://localhost/phpmyadmin.
   2. Select **New**, enter the name `carproject` and press **Create**.
   3. Open **Import**, choose `database/carproject.sql` and run it.
4. Open http://localhost/car-rental-website-php/setup.php and create your admin account. Do this straight away. The page closes itself after the first admin.
5. Open http://localhost/car-rental-website-php.

There are no ready-made passwords. Customers make their own account with **Sign up**.

If you used an older version of this project, create the database again, because the tables are new.

## What to put where

| To do this | Change this |
| :-- | :-- |
| Use another database login | Copy `app/config.example.php` to `app/config.php` and change the four values |
| Create or reset the tables | `database/carproject.sql` |
| Change the sample cars | The last lines of `database/carproject.sql`, or the **Cars** page of the desk |
| Change how far ahead, or how long, people can book | `DAYS_SHOWN` and `LONGEST` in `app/start.php` |
| Draw a new car shape | `assets/cars.js` |
| Change colours | The `:root` line in `assets/style.css` |

`app/config.php` is in `.gitignore`, so your password is never uploaded. Without that file, the site uses XAMPP's defaults: `localhost`, `root`, no password, `carproject`.

## Database

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : makes
    CARS ||--o{ BOOKINGS : "is booked in"
    BOOKINGS ||--o| PAYMENTS : "paid by"
    USERS ||--o{ FEEDBACK : writes
    USERS {
        int id PK
        varchar name
        varchar email
        varchar phone
        varchar licence
        varchar password_hash
        tinyint is_admin
    }
    CARS {
        int id PK
        varchar name
        enum body
        char colour
        enum fuel
        enum gears
        tinyint seats
        int price
        tinyint active
    }
    BOOKINGS {
        int id PK
        int car_id FK
        int user_id FK
        date start_date
        date end_date
        varchar pickup
        varchar destination
        int total
        enum status
    }
    PAYMENTS {
        int booking_id PK
        int amount
        timestamp paid_at
    }
    FEEDBACK {
        int id PK
        int user_id FK
        varchar comment
    }
```

A small table called `login_attempts` slows down password guessing. The full schema is in [`database/carproject.sql`](database/carproject.sql).

## Safety

- Passwords are stored as hashes, and six wrong tries lock that login for 15 minutes.
- Every query sends its values separately from the SQL, and every form carries a secret token.
- The price is worked out on the server, and a car's row is locked while its dates are checked, so nobody can book the same day twice.
- No card details are asked for or stored.

If you put it online, use HTTPS and a database user with its own password.

## Credits

**Designed and built by [Malhar Shah](https://github.com/malharshah04).**

Fonts: [Krona One](https://fonts.google.com/specimen/Krona+One) and [Outfit](https://github.com/Outfitio/Outfit-Fonts), under the SIL Open Font License. An earlier version, still in this repository's history, was based on the MIT-licensed car rental project by Varshith V Hegde. This version is written from scratch.

---

<p align="center">Made with love ❤️ by <a href="https://github.com/malharshah04">Malhar Shah</a></p>
