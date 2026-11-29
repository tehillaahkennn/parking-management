# Parking Management System — User Manual

## 1. Introduction

The Parking Management System is a web application for managing vehicle registration, parking slots, parking sessions, payments, reports, and audit records.

## 2. System Requirements

- PHP 8.3 or a version supported by the project dependencies
- Composer
- MySQL or MariaDB
- Laragon or another compatible local environment
- A modern web browser

## 3. Starting the Application

1. Start MySQL in Laragon.
2. Open PowerShell in the project root.
3. Confirm that the local `.env` file is configured.
4. Start the application:

   ```powershell
   php artisan serve
   ```

5. Open the local URL displayed in the terminal, usually `http://127.0.0.1:8000`.
6. Sign in using an authorized account.

Do not assume default login credentials exist. Ask the project administrator to provide or create an authorized account.

## 4. Login and Logout

1. Open the application's login page.
2. Enter your registered email and password.
3. Submit the login form.
4. When finished, use the application's logout option.

Never share your password or publish credentials in screenshots or documentation.

## 5. Vehicle Management

1. Open the vehicle management section.
2. View existing vehicle records.
3. Use the available form to register a vehicle.
4. Enter the plate number, owner's name, and vehicle type.
5. Save the record and verify that it appears in the list.
6. Use the available search, edit, or delete functions as needed.

Vehicles with existing parking history may be restricted from deletion.

## 6. Parking Slot Management

1. Open the parking slot management section.
2. Review slot numbers, types, and availability.
3. Add or edit a slot if your account has permission.
4. Confirm that the slot type is compatible with the vehicle.
5. Check that the slot is available before assigning a vehicle.

Do not manually mark a slot available while an active parking session still occupies it.

## 7. Vehicle Check-in

1. Open the parking management section.
2. Choose the check-in action.
3. Enter or select the vehicle details required by the form.
4. Select a compatible, available parking slot.
5. Submit the form.
6. Verify that the parking session is recorded and the slot becomes occupied.

The system should reject an attempt to use an occupied or incompatible slot.

## 8. Vehicle Checkout

1. Find the active parking session.
2. Select the checkout action.
3. Submit the checkout request.
4. Review the calculated parking fee.
5. Verify that the session is completed and the slot becomes available.

A completed parking session should not be checked out a second time.

## 9. Recording Payments

1. Open the payment management section.
2. Select an eligible completed parking session.
3. Choose one of the payment methods supported by the application: Cash, GCash, or Card.
4. Submit the payment.
5. Verify the recorded amount and payment details.

The application is designed to reject payments before checkout and duplicate payments for the same parking record.

## 10. Viewing Reports

The application provides parking activity and payment reports.

1. Open the reports section.
2. Choose the parking report or payment report.
3. Enter the desired start and end dates.
4. Apply the filters.
5. Review the results.
6. Use the print option if it is available in the current interface.

The parking report filters by entry date. The payment report filters by payment date and displays the applicable revenue total.

## 11. Audit Trail

1. Sign in with an administrator account.
2. Open the audit trail section.
3. Review the available activity records.
4. Use the available search or filtering controls.
5. Check the recorded action, description, user, and IP address when available.

Access to audit records is restricted according to the application's authorization rules.

## 12. User Roles

**Admin:** Intended for administrative functions, including staff management, reports, audit records, and full parking slot management.

**Parking Staff:** Intended for permitted daily parking operations. Administrative functions may be restricted.

The actual permissions depend on the implemented routes and authorization rules.

## 13. Troubleshooting

- **Application does not start:** Check the PHP version, Composer dependencies, and terminal error message.
- **Database connection error:** Confirm that MySQL is running and the `.env` database settings are correct.
- **Login fails:** Verify the account credentials and whether the account is active.
- **Access denied:** Ask an administrator to confirm your role and permissions.
- **Parking action is rejected:** Check slot availability, vehicle compatibility, and the current parking session status.
- **Payment is rejected:** Confirm that checkout is complete and no payment has already been recorded.

Do not reset or erase the database to troubleshoot an error without first backing up important data.

## 14. Security and Data Protection

- Never share account credentials.
- Do not publish the `.env` file or private database information.
- Use authorized accounts only.
- Verify important transaction details before submission.
- Back up important data before schema changes.
- Report unexpected system behavior to the project administrator.

## 15. Project and Testing Information

Repository: https://github.com/tehillaahkennn/parking-management

To run the automated tests from the project root:

```powershell
php artisan test
```

Refer to `README.md`, `docs/ERD.md`, `docs/UML-Class-Diagram.md`, and `docs/TEST-PLAN.md` for the project overview, database relationships, class design, and testing documentation.

---

**Documentation note:** Update this manual after checking the actual running interface. Add genuine screenshots of the login page, dashboard, vehicle management, parking operations, payments, and reports where those screens are implemented.
