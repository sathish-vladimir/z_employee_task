# Employee Management: Specification

## 1. Goal
A mobile app (Flutter) that lists all employees from a Laravel REST API.
Employees who are **active** and have completed **more than 5 years** are highlighted in green.

## 2. Tech Stack
| Layer | Technology |
|---|---|
| Backend | PHP / Laravel (REST API) |
| Database | MySQL |
| Frontend | Flutter (Riverpod) |

## 3. Data Model: `employees`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | auto increment |
| employee_code | string(20) | unique, e.g. EMP001 |
| first_name | string(100) | required |
| last_name | string(100) | required |
| email | string | unique |
| phone | string(20) | nullable |
| department | string(100) | required |
| designation | string(100) | required |
| salary | decimal(10,2) | nullable |
| joining_date | date | required |
| is_active | boolean | default true |
| created_at / updated_at | timestamps | |

## 4. Business Rule
An employee is **highlighted** when BOTH are true:
1. `is_active = true`
2. `joining_date` is strictly earlier than (today minus 5 years)

Edge cases:
- Exactly 5 years completed: **not** highlighted ("more than 5 years").
- 5 years and 1 day: highlighted.
- Inactive employees are never highlighted, regardless of service.

The rule is computed on the backend (`Employee::isHighlighted()`), so the client only reads a boolean.

## 5. API

### GET /api/v1/employees
Returns all employees ordered by `employee_code`.

Response `200`:
```json
{
  "data": [
    {
      "id": 1,
      "employee_code": "EMP001",
      "full_name": "Arun Kumar",
      "email": "arun.kumar@example.com",
      "phone": "9876543210",
      "department": "Engineering",
      "designation": "Senior Developer",
      "salary": "95000.00",
      "joining_date": "2018-11-30",
      "is_active": true,
      "years_of_service": 8,
      "is_highlighted": true
    }
  ]
}
```
Note: `salary` is returned as a string; the client parses it to a number.

## 6. Backend Architecture
Route (`routes/api.php`) -> Controller -> Service -> Model -> MySQL,
with an API Resource shaping the JSON.

| Layer | File | Responsibility |
|---|---|---|
| Route | routes/api.php | URL `/api/v1/employees` |
| Controller | Api/V1/EmployeeController | receive request, return response |
| Service | Services/EmployeeService | fetch employees |
| Model | Models/Employee | table mapping, 5-year rule |
| Resource | Resources/V1/EmployeeResource | JSON shape |

The API is versioned (`v1`) so a future web app or API changes do not break older mobile builds.

## 7. UI (Flutter)
- App bar titled "Employees" with two tabs:
  - **All (n)**: every employee.
  - **5+ Years (n)**: only highlighted employees.
- Each employee is shown as a card with an avatar icon, name, designation, and chips for department, years of service, and salary.
- Highlighted cards have a light green background, a green border, a green avatar, and a green dot at the top right.
- Pull to refresh; loading spinner; error message with Retry button; empty-state message.

## 8. Sample Data
`database/sample_data.sql` inserts 10 employees covering: active > 5 years (3), exactly 5 years (1), active < 5 years (3), inactive long service (2), inactive short service (1).
Expected: 3 highlighted employees.

## 9. Acceptance Criteria
- [ ] `GET /api/v1/employees` returns all 10 employees.
- [ ] Exactly 3 have `is_highlighted = true`.
- [ ] Flutter shows green cards and a green dot for those 3 only.
- [ ] The "5+ Years" tab shows the same 3 employees.

## 10. Out of Scope
Authentication, create/update/delete, pagination, and search.