# School Management System - API Documentation

## Authentication

All API requests require authentication. Include your authentication token in the request header:

```
Authorization: Bearer {token}
```

## Base URL

```
http://localhost:8000/api
```

## Response Format

All responses are in JSON format:

```json
{
  "status": "success",
  "data": { /* resource data */ },
  "message": "Operation successful",
  "errors": null
}
```

## Endpoints

### Students

#### List All Students
```
GET /admin/students
Parameters: page, per_page, search
Response: Paginated list of students
```

#### Create Student
```
POST /admin/students
Body: {
  "first_name": "string",
  "last_name": "string",
  "email": "email",
  "phone": "string",
  "class_id": "integer",
  "admission_number": "string",
  "admission_date": "date",
  "date_of_birth": "date",
  "gender": "male|female|other",
  "address": "string"
}
Response: Created student object
```

#### Get Student Details
```
GET /admin/students/{id}
Response: Student object with relations
```

#### Update Student
```
PUT /admin/students/{id}
Body: Partial update allowed
Response: Updated student object
```

#### Delete Student
```
DELETE /admin/students/{id}
Response: Success message
```

### Teachers

#### List All Teachers
```
GET /admin/teachers
Parameters: page, per_page, search
Response: Paginated list of teachers
```

#### Create Teacher
```
POST /admin/teachers
Body: {
  "first_name": "string",
  "last_name": "string",
  "email": "email",
  "phone": "string",
  "employee_id": "string",
  "employment_date": "date",
  "qualification": "string",
  "gender": "male|female|other",
  "address": "string"
}
Response: Created teacher object
```

#### Get Teacher Details
```
GET /admin/teachers/{id}
Response: Teacher object
```

#### Update Teacher
```
PUT /admin/teachers/{id}
Body: Partial update allowed
Response: Updated teacher object
```

#### Delete Teacher
```
DELETE /admin/teachers/{id}
Response: Success message
```

### Classes

#### List All Classes
```
GET /admin/classes
Parameters: page, per_page
Response: Paginated list of classes
```

#### Create Class
```
POST /admin/classes
Body: {
  "name": "string",
  "section": "string",
  "capacity": "integer"
}
Response: Created class object
```

#### Get Class Details with Students
```
GET /admin/classes/{id}
Response: Class object with students and subjects
```

#### Update Class
```
PUT /admin/classes/{id}
Body: Partial update allowed
Response: Updated class object
```

#### Delete Class
```
DELETE /admin/classes/{id}
Response: Success message
```

### Results

#### List All Results
```
GET /admin/results
Parameters: page, per_page, term_id, student_id
Response: Paginated list of results
```

#### Upload Results
```
POST /admin/results/upload
Body: {
  "term_id": "integer",
  "subject_id": "integer",
  "teacher_id": "integer",
  "results": [
    {
      "student_id": "integer",
      "marks": "decimal",
      "comment": "string"
    }
  ]
}
Response: Upload confirmation
```

#### Approve Result
```
POST /admin/results/{id}/approve
Response: Approval confirmation
```

#### Get Results by Class
```
GET /admin/results/class/{classId}
Response: Paginated results for class
```

### Attendance

#### List Attendance Records
```
GET /admin/attendance
Parameters: page, per_page, class_id, term_id
Response: Paginated attendance records
```

#### Record Attendance
```
POST /admin/attendance
Body: {
  "class_id": "integer",
  "term_id": "integer",
  "attendance_date": "date",
  "attendance": [
    {
      "student_id": "integer",
      "status": "present|absent|late|excused",
      "remark": "string"
    }
  ]
}
Response: Attendance confirmation
```

#### Attendance Report
```
GET /admin/attendance/report
Parameters: class_id, term_id
Response: Attendance statistics
```

### Fees

#### List All Fees
```
GET /admin/fees
Parameters: page, per_page, status
Response: Paginated list of fees
```

#### Bulk Create Fees
```
POST /admin/fees/bulk-create
Body: {
  "term_id": "integer",
  "fee_type": "string",
  "amount": "decimal",
  "due_date": "date",
  "class_id": "integer (optional)"
}
Response: Creation confirmation
```

#### Record Fee Payment
```
POST /admin/fees/{id}/payment
Body: {
  "amount": "decimal",
  "payment_method": "string",
  "payment_date": "date",
  "remarks": "string"
}
Response: Payment confirmation
```

### Academic Sessions

#### List Sessions
```
GET /admin/sessions
Parameters: page, per_page
Response: Paginated sessions
```

#### Create Session
```
POST /admin/sessions
Body: {
  "name": "string",
  "start_date": "date",
  "end_date": "date"
}
Response: Created session
```

#### Set Current Session
```
POST /admin/sessions/{id}/set-current
Response: Confirmation
```

### Terms

#### List Session Terms
```
GET /admin/sessions/{sessionId}/terms
Response: Terms for session
```

#### Create Term
```
POST /admin/sessions/{sessionId}/terms
Body: {
  "name": "string",
  "start_date": "date",
  "end_date": "date"
}
Response: Created term
```

#### Set Current Term
```
POST /admin/terms/{id}/set-current
Response: Confirmation
```

### Announcements

#### List Announcements
```
GET /admin/announcements
Parameters: page, per_page, category
Response: Paginated announcements
```

#### Create Announcement
```
POST /admin/announcements
Body: {
  "title": "string",
  "content": "string",
  "category": "general|academic|event|important",
  "expires_at": "datetime"
}
Response: Created announcement
```

#### Publish Announcement
```
POST /admin/announcements/{id}/publish
Response: Confirmation
```

#### Update Announcement
```
PUT /admin/announcements/{id}
Body: Partial update allowed
Response: Updated announcement
```

#### Delete Announcement
```
DELETE /admin/announcements/{id}
Response: Success message
```

## Subjects

#### List All Subjects
```
GET /admin/subjects
Parameters: page, per_page
Response: Paginated list of subjects
```

#### Create Subject (Inline)
```
POST /admin/subjects
Body: {
  "name": "string",
  "code": "string",
  "description": "string"
}
Response: Created subject
```

#### Update Subject
```
PUT /admin/subjects/{id}
Body: Partial update allowed
Response: Updated subject
```

#### Delete Subject
```
DELETE /admin/subjects/{id}
Response: Success message
```

## Error Codes

- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

## Rate Limiting

API requests are rate-limited to 60 requests per minute per user.

## Pagination

Default results per page: 20
Maximum results per page: 100

## Filtering & Searching

Most endpoints support filtering via query parameters:

```
GET /admin/students?status=active&class_id=1&search=john
```

## Webhook Events (Coming Soon)

- `student.created` - When new student is added
- `result.published` - When results are published
- `fee.payment.received` - When fee payment is recorded
- `announcement.published` - When announcement is published

## Example Requests

### Create a New Student with cURL

```bash
curl -X POST http://localhost:8000/admin/students \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "class_id": 1,
    "admission_number": "ADM001",
    "admission_date": "2024-01-15",
    "date_of_birth": "2008-05-20",
    "gender": "male"
  }'
```

### Record Student Attendance with cURL

```bash
curl -X POST http://localhost:8000/admin/attendance \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "class_id": 1,
    "term_id": 1,
    "attendance_date": "2024-01-20",
    "attendance": [
      {
        "student_id": 1,
        "status": "present"
      },
      {
        "student_id": 2,
        "status": "absent"
      }
    ]
  }'
```

## Support

For API support, email: api-support@scolarstica.com
