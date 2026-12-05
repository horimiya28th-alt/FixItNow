# FixItNow - Project Development 2 (Services and Booking)

Adds on top of the Account increment:
- Public service catalog with search, category filter and price sort
- Provider service listings (add, edit, activate/deactivate)
- Booking: "Book a service" form, My bookings, booking details, provider Job requests
- Booking rules: date at least 2 hours ahead (max 60 days), description at least 10 characters,
  address required, no double booking (accepted jobs block a 2-hour window), status lifecycle

Status flow: pending -> accepted / declined / cancelled; accepted -> completed / cancelled.
(Payment and the "confirmed" step are added in the PayMongo increment. A job can be completed
only on or after its scheduled time; the rule is relaxed when APP_ENV=local so you can demo it.)

Before running, set the app time zone in .env so "past date" checks use Philippine time:
    APP_TIMEZONE=Asia/Manila
