# 📡 API Reference

Complete API documentation untuk semua backend endpoints.

---

## 🔐 Authentication

Semua admin endpoints require session authentication kecuali yang ditandai `[Public]`.

### Check Session Status
```php
// Helper function available in all files
is_logged_in()  // Returns: boolean
```

---

## 👤 Profile API

### Get Profile
**Endpoint**: `php/profile_crud.php` atau `php/profile_crud_supabase.php`  
**Method**: `GET`  
**Auth**: Public  

**Response Success**:
```json
{
  "success": true,
  "data": {
    "id": "uuid-or-int",
    "nama": "John Doe",
    "deskripsi": "Web Developer & Designer",
    "foto": "profile.jpg",
    "email": "john@example.com",
    "phone": "+62812345678",
    "location": "Jakarta, Indonesia",
    "social_links": {
      "github": "https://github.com/johndoe",
      "linkedin": "https://linkedin.com/in/johndoe"
    }
  }
}
```

### Update Profile
**Endpoint**: `php/profile_crud.php` atau `php/profile_crud_supabase.php`  
**Method**: `POST`  
**Auth**: Required  
**Content-Type**: `multipart/form-data`

**Request Body**:
```javascript
const formData = new FormData();
formData.append('action', 'update');
formData.append('nama', 'John Doe');
formData.append('deskripsi', 'Web Developer');
formData.append('email', 'john@example.com');
formData.append('phone', '+62812345678');
formData.append('location', 'Jakarta');
formData.append('github', 'https://github.com/johndoe');
formData.append('linkedin', 'https://linkedin.com/in/johndoe');
formData.append('foto', fileObject); // Optional: File object
```

**Response Success**:
```json
{
  "success": true,
  "message": "Profile updated successfully",
  "foto_url": "uploads/profile/filename.jpg"
}
```

**Response Error**:
```json
{
  "success": false,
  "message": "Error description"
}
```

---

## 📁 Project API

### Get All Projects
**Endpoint**: `php/project_crud.php?action=get` atau `php/project_crud_supabase.php?action=get`  
**Method**: `GET`  
**Auth**: Public  

**Query Parameters**:
- `status` (optional): Filter by status (`active` or `archived`)
- `limit` (optional): Limit results (default: all)

**Example**:
```javascript
fetch('php/project_crud_supabase.php?action=get&status=active')
```

**Response Success**:
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid-or-int",
      "judul": "E-Commerce Website",
      "deskripsi": "Full-stack e-commerce platform",
      "teknologi": "React, Node.js, MongoDB",
      "gambar": "project1.jpg",
      "link": "https://example.com",
      "status": "active",
      "created_at": "2024-01-15T10:30:00Z"
    }
  ]
}
```

### Create Project
**Endpoint**: `php/project_crud.php` atau `php/project_crud_supabase.php`  
**Method**: `POST`  
**Auth**: Required  
**Content-Type**: `multipart/form-data`

**Request Body**:
```javascript
const formData = new FormData();
formData.append('action', 'create');
formData.append('judul', 'New Project');
formData.append('deskripsi', 'Project description');
formData.append('teknologi', 'React, Node.js');
formData.append('link', 'https://project.com');
formData.append('status', 'active');
formData.append('gambar', fileObject); // Required: Image file
```

**Response Success**:
```json
{
  "success": true,
  "message": "Project created successfully",
  "project_id": "new-uuid-or-int",
  "gambar_url": "uploads/projects/filename.jpg"
}
```

### Update Project
**Endpoint**: `php/project_crud.php` atau `php/project_crud_supabase.php`  
**Method**: `POST`  
**Auth**: Required  
**Content-Type**: `multipart/form-data`

**Request Body**:
```javascript
const formData = new FormData();
formData.append('action', 'update');
formData.append('id', 'project-id');
formData.append('judul', 'Updated Title');
formData.append('deskripsi', 'Updated description');
formData.append('teknologi', 'Vue.js, Firebase');
formData.append('link', 'https://updated.com');
formData.append('status', 'active');
formData.append('gambar', fileObject); // Optional: New image
```

**Response Success**:
```json
{
  "success": true,
  "message": "Project updated successfully",
  "gambar_url": "uploads/projects/new-filename.jpg"
}
```

### Delete Project
**Endpoint**: `php/project_crud.php` atau `php/project_crud_supabase.php`  
**Method**: `POST`  
**Auth**: Required  
**Content-Type**: `application/x-www-form-urlencoded`

**Request Body**:
```javascript
fetch('php/project_crud_supabase.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  body: new URLSearchParams({
    action: 'delete',
    id: 'project-id'
  })
})
```

**Response Success**:
```json
{
  "success": true,
  "message": "Project deleted successfully"
}
```

---

## 📧 Contact API

### Submit Contact Form
**Endpoint**: `php/contact_handler.php` atau `php/contact_handler_supabase.php`  
**Method**: `POST`  
**Auth**: Public  
**Content-Type**: `application/x-www-form-urlencoded`

**Request Body**:
```javascript
fetch('php/contact_handler_supabase.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  body: new URLSearchParams({
    name: 'John Doe',
    email: 'john@example.com',
    subject: 'Project Inquiry',
    message: 'I would like to discuss a project...'
  })
})
```

**Response Success**:
```json
{
  "success": true,
  "message": "Message sent successfully"
}
```

**Response Error**:
```json
{
  "success": false,
  "message": "Invalid email address"
}
```

### Get All Messages [Admin]
**Endpoint**: `php/contact_crud.php` atau `php/contact_crud_supabase.php`  
**Method**: `GET`  
**Auth**: Required  

**Response Success**:
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid-or-int",
      "name": "John Doe",
      "email": "john@example.com",
      "subject": "Project Inquiry",
      "message": "I would like to discuss...",
      "status": "unread",
      "ip_address": "192.168.1.1",
      "created_at": "2024-01-15T10:30:00Z"
    }
  ]
}
```

### Mark Message as Read [Admin]
**Endpoint**: `php/contact_crud.php` atau `php/contact_crud_supabase.php`  
**Method**: `POST`  
**Auth**: Required  

**Request Body**:
```javascript
fetch('php/contact_crud_supabase.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  body: new URLSearchParams({
    action: 'mark_read',
    id: 'message-id'
  })
})
```

**Response Success**:
```json
{
  "success": true,
  "message": "Message marked as read"
}
```

### Delete Message [Admin]
**Endpoint**: `php/contact_crud.php` atau `php/contact_crud_supabase.php`  
**Method**: `POST`  
**Auth**: Required  

**Request Body**:
```javascript
fetch('php/contact_crud_supabase.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  body: new URLSearchParams({
    action: 'delete',
    id: 'message-id'
  })
})
```

**Response Success**:
```json
{
  "success": true,
  "message": "Message deleted successfully"
}
```

---

## 🔑 Authentication API

### Login
**Endpoint**: `php/login.php` atau `php/login_supabase.php`  
**Method**: `POST`  
**Auth**: Public  
**Content-Type**: `application/x-www-form-urlencoded`

**Request Body**:
```javascript
fetch('php/login_supabase.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  body: new URLSearchParams({
    username: 'admin',
    password: 'admin123'
  })
})
```

**Success Response** (Redirect):
```
HTTP 302 Found
Location: ../admin/dashboard.php
```

**Error Response** (Redirect):
```
HTTP 302 Found
Location: ../login.html?error=invalid
```

### Logout
**Endpoint**: `php/logout.php` atau `php/logout_supabase.php`  
**Method**: `GET`  
**Auth**: Required  

**Response** (Redirect):
```
HTTP 302 Found
Location: ../login.html
```

---

## 🔧 Supabase Helper Functions

Available in `php/config_supabase.php`:

### Query Data
```php
/**
 * Query data from Supabase table
 * @param string $table Table name
 * @param array $filters Optional filters
 * @param string $select Column selection (default: '*')
 * @return array ['success' => bool, 'data' => array]
 */
supabase_query($table, $filters = [], $select = '*')

// Examples:
$users = supabase_query('users', ['username' => 'eq.admin']);
$projects = supabase_query('project', ['status' => 'eq.active', 'order' => 'created_at.desc']);
$profile = supabase_query('profile', ['limit' => 1]);
```

### Insert Data
```php
/**
 * Insert data into Supabase table
 * @param string $table Table name
 * @param array $data Data to insert
 * @return array ['success' => bool, 'data' => array]
 */
supabase_insert($table, $data)

// Example:
$result = supabase_insert('project', [
    'judul' => 'New Project',
    'deskripsi' => 'Description',
    'teknologi' => 'React',
    'status' => 'active'
]);
```

### Update Data
```php
/**
 * Update data in Supabase table
 * @param string $table Table name
 * @param string $id Record ID (UUID)
 * @param array $data Data to update
 * @return array ['success' => bool, 'data' => array]
 */
supabase_update($table, $id, $data)

// Example:
$result = supabase_update('profile', $profile_id, [
    'nama' => 'Updated Name',
    'deskripsi' => 'Updated Bio'
]);
```

### Delete Data
```php
/**
 * Delete data from Supabase table
 * @param string $table Table name
 * @param string $id Record ID (UUID)
 * @return array ['success' => bool]
 */
supabase_delete($table, $id)

// Example:
$result = supabase_delete('project', $project_id);
```

### Upload File to Storage
```php
/**
 * Upload file to Supabase Storage
 * @param string $bucket Bucket name
 * @param string $path File path in bucket
 * @param string $filePath Local file path
 * @param string $contentType MIME type
 * @return array ['success' => bool, 'url' => string]
 */
supabase_upload_file($bucket, $path, $filePath, $contentType)

// Example:
$result = supabase_upload_file(
    'portfolio-images',
    'projects/' . $filename,
    $_FILES['gambar']['tmp_name'],
    $_FILES['gambar']['type']
);
```

### Delete File from Storage
```php
/**
 * Delete file from Supabase Storage
 * @param string $bucket Bucket name
 * @param string $path File path in bucket
 * @return array ['success' => bool]
 */
supabase_delete_file($bucket, $path)

// Example:
$result = supabase_delete_file('portfolio-images', 'projects/old-image.jpg');
```

---

## ✅ Validation Helpers

Available in `php/config_supabase.php`:

### Email Validation
```php
is_valid_email($email)  // Returns: boolean
```

### UUID Validation
```php
is_valid_uuid($uuid)  // Returns: boolean
```

### Image Validation
```php
is_valid_image($file)  // Returns: boolean
// Checks: file type, size, and validity
```

### File Size Validation
```php
is_valid_file_size($fileSize, $maxSize = 5242880)  // Returns: boolean
// Default max: 5MB
```

### Input Sanitization
```php
clean_input($data)  // Returns: string
// Removes whitespace, strips tags, converts special chars
```

---

## 🚨 Error Handling

All API endpoints return consistent error format:

### Error Response Structure
```json
{
  "success": false,
  "message": "Human-readable error message",
  "error_code": "ERROR_CODE",
  "details": {}  // Optional: Additional error details
}
```

### Common Error Codes

| Code | Description |
|------|-------------|
| `AUTH_REQUIRED` | Authentication required |
| `INVALID_CREDENTIALS` | Wrong username/password |
| `INVALID_EMAIL` | Email format invalid |
| `INVALID_UUID` | UUID format invalid |
| `FILE_TOO_LARGE` | File exceeds max size |
| `INVALID_FILE_TYPE` | File type not allowed |
| `UPLOAD_FAILED` | File upload failed |
| `DATABASE_ERROR` | Database operation failed |
| `NOT_FOUND` | Resource not found |
| `VALIDATION_ERROR` | Input validation failed |

### Error Logging

Errors are logged to `logs/php-errors.log` (create logs folder):

```php
log_error($message)  // Helper function

// Example:
log_error('Failed to upload file: ' . $error_message);
```

---

## 📊 Rate Limiting

### Supabase Rate Limits
- Free tier: 100 requests/second
- Pro tier: 1000 requests/second

### Best Practices
- Cache frequently accessed data
- Use batch operations when possible
- Implement frontend rate limiting
- Monitor usage in Supabase Dashboard

---

## 🔒 Security Headers

All responses include security headers:

```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Content-Security-Policy: default-src 'self'
```

Configure in `.htaccess`:
```apache
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
</IfModule>
```

---

## 📝 Request Examples

### JavaScript Fetch API

**GET Request**:
```javascript
fetch('php/project_crud_supabase.php?action=get&status=active')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Projects:', data.data);
    } else {
      console.error('Error:', data.message);
    }
  })
  .catch(error => console.error('Network error:', error));
```

**POST Request with Form Data**:
```javascript
const formData = new FormData();
formData.append('action', 'create');
formData.append('judul', 'New Project');
formData.append('gambar', fileInput.files[0]);

fetch('php/project_crud_supabase.php', {
  method: 'POST',
  body: formData
})
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Success:', data.message);
    }
  });
```

**POST Request with URL Encoded**:
```javascript
fetch('php/contact_crud_supabase.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  body: new URLSearchParams({
    action: 'mark_read',
    id: 'message-id'
  })
})
  .then(response => response.json())
  .then(data => console.log(data));
```

### jQuery Ajax (Alternative)

```javascript
// GET request
$.ajax({
  url: 'php/project_crud_supabase.php',
  type: 'GET',
  data: { action: 'get', status: 'active' },
  success: function(response) {
    if (response.success) {
      console.log(response.data);
    }
  }
});

// POST with FormData
var formData = new FormData($('#projectForm')[0]);
$.ajax({
  url: 'php/project_crud_supabase.php',
  type: 'POST',
  data: formData,
  processData: false,
  contentType: false,
  success: function(response) {
    console.log(response);
  }
});
```

---

## 🧪 Testing APIs

### Using cURL

**GET Request**:
```bash
curl "http://localhost:8000/php/project_crud_supabase.php?action=get"
```

**POST Request**:
```bash
curl -X POST http://localhost:8000/php/contact_handler_supabase.php \
  -d "name=John Doe" \
  -d "email=john@example.com" \
  -d "subject=Test" \
  -d "message=Test message"
```

**POST with File**:
```bash
curl -X POST http://localhost:8000/php/profile_crud_supabase.php \
  -F "action=update" \
  -F "nama=John Doe" \
  -F "foto=@/path/to/image.jpg"
```

### Using Postman

1. Create new request
2. Set method (GET/POST)
3. Enter URL
4. For POST with files:
   - Select Body → form-data
   - Add key-value pairs
   - For files, select "File" type
5. Click Send

---

## 📚 Additional Resources

- [Supabase REST API Docs](https://supabase.com/docs/reference/javascript/select)
- [PHP cURL Documentation](https://www.php.net/manual/en/book.curl.php)
- [Fetch API MDN](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API)

---

## 💡 Tips & Best Practices

1. **Always handle errors**: Check `success` property in response
2. **Validate on frontend**: Reduce unnecessary API calls
3. **Use loading states**: Show user that request is processing
4. **Cache data**: Don't fetch same data repeatedly
5. **Secure API keys**: Never expose service key to frontend
6. **Test with real data**: Use actual files and data during testing
7. **Monitor performance**: Check response times in browser DevTools
8. **Log errors**: Use `console.error()` for debugging

---

**Questions? Check [QUICKSTART.md](QUICKSTART.md) or [SUPABASE_SETUP.md](SUPABASE_SETUP.md)!**
