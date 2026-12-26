# EarnWave

EarnWave is a PHP web application with public pages, member accounts and an admin workspace. Its dashboard separates account activity, scheduled plans and support requests so each can be reviewed independently.

## Explore the code

- **Public pages** — [index.php](index.php) assembles the landing page. [plan.php](plan.php) and [contact.php](contact.php) cover plan information and enquiries.
- **Account activity** — [Transactions](dashboard/transactions.php), [deposit history](dashboard/deposit-history.php) and [withdrawal history](dashboard/withdraw-log.php) provide different views of account records.
- **Scheduling** — [Scheduled plans](dashboard/schedule-invests.php) and the [activity log](dashboard/invest-logs.php) present upcoming and past entries.
- **Support** — Members can [open a ticket](dashboard/open-ticket.php) and return to the [ticket list](dashboard/tickets.php). Admin pages live under [admin/](admin/).

## Development requirements

Use PHP with MySQLi and a local MySQL database. This checkout includes connection code but no database schema or migration set. Obtain the matching schema before trying the account pages.

Use fictional member records and keep external services disconnected for development. To check a dashboard change, compare a sample entry in the transaction list with its detailed history view, then check how the same screens handle an empty account.
