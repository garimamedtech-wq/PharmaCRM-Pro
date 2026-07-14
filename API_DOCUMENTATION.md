# PharmaCRM API Documentation

## Base URL
```
http://localhost:8000/api/v1
```

## Authentication
All protected endpoints require Bearer token authentication via Sanctum.

**Header:**
```
Authorization: Bearer {token}
```

---

## Models & Relationships

### Hospital
- **Fields:** name, email, phone, address, city, state, pincode, hospital_type, beds, accreditation, is_active
- **Relationships:**
  - Has Many Doctors
  - Has Many Clinics
  - Has Many Patients
  - Has Many DCR Records

### Clinic
- **Fields:** name, email, phone, hospital_id, clinic_type, specialization, address, city, timing_open, timing_close, capacity, is_active
- **Relationships:**
  - Belongs To Hospital
  - Has Many Doctors
  - Has Many Patients
  - Has Many Appointments

### Doctor
- **Fields:** name, email, phone, specialization, qualification, registration_number, hospital_id, clinic_id, address, city, is_active
- **Relationships:**
  - Belongs To Hospital
  - Belongs To Clinic
  - Has Many Patients (through pivot table)
  - Has Many DCR Records

### Patient
- **Fields:** first_name, last_name, email, phone, date_of_birth, gender, blood_group, address, city, hospital_id, clinic_id, primary_doctor_id, medical_history, allergies, chronic_diseases, is_active
- **Relationships:**
  - Belongs To Hospital
  - Belongs To Clinic
  - Belongs To Doctor (primary)
  - Has Many Doctors (through pivot table)
  - Has Many Prescriptions
  - Has Many Appointments

---

## API Endpoints

### Authentication

#### Login
```
POST /auth/login
Content-Type: application/json

{
  "email": "doctor@example.com",
  "password": "password123"
}

Response:
{
  "success": true,
  "token": "your_api_token_here",
  "user": { ... }
}
```

#### Logout
```
POST /auth/logout
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Logged out successfully"
}
```

#### Get Profile
```
GET /auth/profile
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": { ... user data ... }
}
```

---

### Hospitals

#### List All Hospitals
```
GET /hospitals
Authorization: Bearer {token}

Query Parameters:
  - per_page: 15 (default)
  - page: 1 (default)
  - city: "Mumbai"
  - type: "private" (government, private, ngo)
  - is_active: true
  - search: "search_term"

Response:
{
  "success": true,
  "data": [ { ... }, { ... } ],
  "pagination": {
    "total": 100,
    "per_page": 15,
    "current_page": 1,
    "last_page": 7
  }
}
```

#### Get Single Hospital
```
GET /hospitals/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Apollo Hospital",
    "email": "info@apollo.com",
    "phone": "+91-9876543210",
    "address": "123 Main Street",
    "city": "Mumbai",
    "state": "Maharashtra",
    "pincode": "400001",
    "hospital_type": "private",
    "beds": 500,
    "is_active": true,
    "doctors": [ ... ],
    "clinics": [ ... ],
    "patients": [ ... ]
  }
}
```

#### Create Hospital
```
POST /hospitals
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Apollo Hospital",
  "email": "info@apollo.com",
  "phone": "+91-9876543210",
  "address": "123 Main Street",
  "city": "Mumbai",
  "state": "Maharashtra",
  "pincode": "400001",
  "hospital_type": "private",
  "beds": 500,
  "is_active": true
}

Response:
{
  "success": true,
  "message": "Hospital created successfully",
  "data": { ... }
}
```

#### Update Hospital
```
PUT /hospitals/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Apollo Hospital Updated",
  "beds": 600
}

Response:
{
  "success": true,
  "message": "Hospital updated successfully",
  "data": { ... }
}
```

#### Delete Hospital
```
DELETE /hospitals/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Hospital deleted successfully"
}
```

---

### Clinics

#### List All Clinics
```
GET /clinics
Authorization: Bearer {token}

Query Parameters:
  - hospital_id: 1
  - city: "Mumbai"
  - type: "specialized"
  - specialization: "Cardiology"
  - is_active: true
  - search: "search_term"
  - per_page: 15
  - page: 1

Response:
{
  "success": true,
  "data": [ { ... }, { ... } ],
  "pagination": { ... }
}
```

#### Get Single Clinic
```
GET /clinics/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Cardiology Clinic",
    "email": "cardio@apollo.com",
    "phone": "+91-9876543211",
    "hospital_id": 1,
    "clinic_type": "specialized",
    "specialization": "Cardiology",
    "address": "123 Main Street, Floor 2",
    "city": "Mumbai",
    "timing_open": "09:00",
    "timing_close": "18:00",
    "capacity": 50,
    "is_active": true,
    "hospital": { ... },
    "doctors": [ ... ],
    "patients": [ ... ]
  }
}
```

#### Create Clinic
```
POST /clinics
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Cardiology Clinic",
  "email": "cardio@apollo.com",
  "phone": "+91-9876543211",
  "hospital_id": 1,
  "clinic_type": "specialized",
  "specialization": "Cardiology",
  "address": "123 Main Street, Floor 2",
  "city": "Mumbai",
  "state": "Maharashtra",
  "pincode": "400001",
  "timing_open": "09:00",
  "timing_close": "18:00",
  "capacity": 50,
  "is_active": true
}

Response:
{
  "success": true,
  "message": "Clinic created successfully",
  "data": { ... }
}
```

#### Update Clinic
```
PUT /clinics/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated Cardiology Clinic",
  "capacity": 75
}

Response:
{
  "success": true,
  "message": "Clinic updated successfully",
  "data": { ... }
}
```

#### Delete Clinic
```
DELETE /clinics/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Clinic deleted successfully"
}
```

---

### Doctors

#### List All Doctors
```
GET /doctors
Authorization: Bearer {token}

Query Parameters:
  - hospital_id: 1
  - clinic_id: 2
  - is_active: true
  - search: "search_term"
  - per_page: 15
  - page: 1

Response:
{
  "success": true,
  "data": [ { ... }, { ... } ],
  "pagination": { ... }
}
```

#### Get Single Doctor
```
GET /doctors/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Dr. John Smith",
    "email": "john@apollo.com",
    "phone": "+91-9876543212",
    "specialization": "Cardiology",
    "qualification": "MD Cardiology",
    "registration_number": "REG123456",
    "hospital_id": 1,
    "clinic_id": 2,
    "is_active": true,
    "hospital": { ... },
    "clinic": { ... },
    "patients": [ ... ]
  }
}
```

#### Create Doctor
```
POST /doctors
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Dr. John Smith",
  "email": "john@apollo.com",
  "phone": "+91-9876543212",
  "specialization": "Cardiology",
  "qualification": "MD Cardiology",
  "registration_number": "REG123456",
  "hospital_id": 1,
  "clinic_id": 2,
  "address": "123 Main Street",
  "city": "Mumbai",
  "state": "Maharashtra",
  "pincode": "400001",
  "is_active": true
}

Response:
{
  "success": true,
  "message": "Doctor created successfully",
  "data": { ... }
}
```

#### Update Doctor
```
PUT /doctors/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "specialization": "Cardiology & Interventional"
}

Response:
{
  "success": true,
  "message": "Doctor updated successfully",
  "data": { ... }
}
```

#### Delete Doctor
```
DELETE /doctors/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Doctor deleted successfully"
}
```

---

### Patients

#### List All Patients
```
GET /patients
Authorization: Bearer {token}

Query Parameters:
  - hospital_id: 1
  - clinic_id: 2
  - gender: "male"
  - blood_group: "O+"
  - city: "Mumbai"
  - chronic_diseases: true
  - is_active: true
  - search: "search_term"
  - per_page: 15
  - page: 1

Response:
{
  "success": true,
  "data": [ { ... }, { ... } ],
  "pagination": { ... }
}
```

#### Get Single Patient
```
GET /patients/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "first_name": "Rajesh",
    "last_name": "Kumar",
    "email": "rajesh@example.com",
    "phone": "+91-9876543213",
    "date_of_birth": "1985-05-15",
    "age": 39,
    "gender": "male",
    "blood_group": "O+",
    "address": "456 Oak Street",
    "city": "Mumbai",
    "state": "Maharashtra",
    "pincode": "400002",
    "hospital_id": 1,
    "clinic_id": 2,
    "primary_doctor_id": 1,
    "medical_history": "Hypertension, Diabetes",
    "allergies": "Penicillin",
    "chronic_diseases": "Type 2 Diabetes, Hypertension",
    "is_active": true,
    "hospital": { ... },
    "clinic": { ... },
    "primaryDoctor": { ... },
    "doctors": [ ... ],
    "prescriptions": [ ... ]
  }
}
```

#### Create Patient
```
POST /patients
Authorization: Bearer {token}
Content-Type: application/json

{
  "first_name": "Rajesh",
  "last_name": "Kumar",
  "email": "rajesh@example.com",
  "phone": "+91-9876543213",
  "date_of_birth": "1985-05-15",
  "gender": "male",
  "blood_group": "O+",
  "address": "456 Oak Street",
  "city": "Mumbai",
  "state": "Maharashtra",
  "pincode": "400002",
  "emergency_contact": "Priya Kumar",
  "emergency_phone": "+91-9876543214",
  "hospital_id": 1,
  "clinic_id": 2,
  "primary_doctor_id": 1,
  "medical_history": "Hypertension, Diabetes",
  "allergies": "Penicillin",
  "chronic_diseases": "Type 2 Diabetes, Hypertension",
  "is_active": true
}

Response:
{
  "success": true,
  "message": "Patient created successfully",
  "data": { ... }
}
```

#### Update Patient
```
PUT /patients/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "chronic_diseases": "Type 2 Diabetes, Hypertension, Thyroid"
}

Response:
{
  "success": true,
  "message": "Patient updated successfully",
  "data": { ... }
}
```

#### Delete Patient
```
DELETE /patients/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Patient deleted successfully"
}
```

---

## Error Responses

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Unauthorized"
}
```

### 422 Validation Error
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."],
    "phone": ["The phone must be unique."]
  }
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Resource not found"
}
```

### 500 Server Error
```json
{
  "success": false,
  "message": "Server error"
}
```

---

## Testing with Thunder Client

### 1. Login & Get Token
```
POST /auth/login
Content-Type: application/json

{
  "email": "doctor@pharmacrm.com",
  "password": "password123"
}
```

### 2. Create Hospital
```
POST /hospitals
Authorization: Bearer {token_from_login}
Content-Type: application/json

{
  "name": "Apollo Hospital Mumbai",
  "email": "apollo@example.com",
  "phone": "+91-9876543210",
  "address": "123 Main Street",
  "city": "Mumbai",
  "state": "Maharashtra",
  "pincode": "400001",
  "hospital_type": "private",
  "beds": 500,
  "is_active": true
}
```

### 3. List Hospitals
```
GET /hospitals?city=Mumbai&type=private&per_page=10
Authorization: Bearer {token_from_login}
```

---

## Rate Limiting

All API endpoints are rate limited to:
- **Authenticated requests:** 60 requests per minute per user
- **Public requests:** 30 requests per minute per IP

---

## Pagination

All list endpoints support pagination:
```
per_page: 15 (default, max 100)
page: 1 (default)
```

Response includes:
```json
{
  "data": [ ... ],
  "pagination": {
    "total": 1000,
    "per_page": 15,
    "current_page": 1,
    "last_page": 67
  }
}
```

---

## Sorting & Filtering

### Common Query Parameters
- `search`: Search by multiple fields (name, email, phone)
- `is_active`: Filter by active status (true/false)
- `city`: Filter by city
- `per_page`: Items per page
- `page`: Page number
- `sort_by`: Field to sort by
- `sort_order`: asc or desc

### Example
```
GET /doctors?search=john&specialization=Cardiology&is_active=true&sort_by=name&sort_order=asc
```

---

## Next Steps

1. Create remaining models (Prescription, Appointment, MedicalRecord, DCRRecord, MTPRecord)
2. Set up authentication endpoints
3. Create Export/Import endpoints for Excel
4. Set up PDF report generation
5. Implement role-based access control
6. Add comprehensive test suite
7. Generate API documentation (Swagger/OpenAPI)

For more information, refer to [PACKAGES.md](PACKAGES.md) and [README.md](README.md)
