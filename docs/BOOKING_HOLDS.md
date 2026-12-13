# When a room is reserved (and when it frees)

## Short version

| Step | Room blocked? |
|------|----------------|
| Search / pick dates | No |
| “Book” → login / checkout page (session only) | No |
| Confirm checkout (cash, Paynow, or EcoCash) | **Yes** — dates written to `room_booked_dates` |
| Paynow / EcoCash paid | Still blocked (now paid) |
| Paynow cancelled or failed | **Freed** |
| Guest cancels unpaid pending (before check-in) | **Freed** |
| Admin cancels | **Freed** |
| Abandoned Paynow / EcoCash (no pay, no cancel) | **Freed after 30 minutes** (`bookings:release-expired-holds`) |
| Cash on arrival unpaid | Stays blocked until staff cancel or guest cancels |

Session “intent” never blocks inventory. Only a saved booking does.

## Rules the code enforces

1. **Peak night capacity** — availability is “free rooms on the busiest night of the stay”, not a sum of every overlapping booking (which under-counted free rooms).
2. **Checkout lock** — confirming a stay locks the room row, re-checks stock, then creates the booking so two people cannot take the last room together.
3. **Online hold TTL** — unpaid Paynow/EcoCash bookings older than `HOTEL_ONLINE_HOLD_MINUTES` (default 30) are cancelled and the dates released. Cash-on-arrival is not auto-expired.
4. **Failed Paynow start** — booking is deleted so dates are free again.

## Ops

- Scheduler runs `bookings:release-expired-holds` every five minutes.
- Override: `HOTEL_ONLINE_HOLD_MINUTES=45` in `.env`.
