# 🤝 Contributing Guidelines

Terima kasih telah tertarik untuk berkontribusi pada 3D Portfolio Web Application! Dokumen ini berisi panduan untuk berkontribusi pada project ini.

## 📋 Table of Contents

- [Code of Conduct](#code-of-conduct)
- [How to Contribute](#how-to-contribute)
- [Development Setup](#development-setup)
- [Coding Standards](#coding-standards)
- [Commit Guidelines](#commit-guidelines)
- [Pull Request Process](#pull-request-process)
- [Reporting Bugs](#reporting-bugs)
- [Suggesting Features](#suggesting-features)

## 📜 Code of Conduct

### Our Pledge

We pledge to make participation in our project a harassment-free experience for everyone, regardless of:
- Age, body size, disability
- Ethnicity, gender identity
- Level of experience
- Nationality, personal appearance
- Race, religion
- Sexual identity and orientation

### Our Standards

**Positive behavior includes:**
- ✅ Using welcoming and inclusive language
- ✅ Being respectful of differing viewpoints
- ✅ Gracefully accepting constructive criticism
- ✅ Focusing on what is best for the community
- ✅ Showing empathy towards other community members

**Unacceptable behavior includes:**
- ❌ Trolling, insulting/derogatory comments
- ❌ Public or private harassment
- ❌ Publishing others' private information
- ❌ Other unprofessional conduct

## 🛠️ How to Contribute

### Types of Contributions

We welcome various types of contributions:

1. **Code Contributions**
   - Bug fixes
   - New features
   - Performance improvements
   - Code refactoring

2. **Documentation**
   - README improvements
   - Code comments
   - Tutorial creation
   - Translation

3. **Design**
   - UI/UX improvements
   - Graphics and assets
   - 3D models
   - Icons and illustrations

4. **Testing**
   - Bug reporting
   - Testing new features
   - Writing test cases
   - Performance testing

5. **Community**
   - Answering questions
   - Helping new contributors
   - Writing blog posts
   - Creating videos/tutorials

## 💻 Development Setup

### 1. Fork & Clone

```bash
# Fork the repository on GitHub
# Then clone your fork:
git clone https://github.com/YOUR-USERNAME/project-name.git
cd project-name
```

### 2. Setup Development Environment

```bash
# Install XAMPP/WAMP/LAMP
# Import database
mysql -u root -p < database.sql

# Configure database connection
# Edit php/config.php with your credentials
```

### 3. Create a Branch

```bash
# Create a new branch for your feature
git checkout -b feature/your-feature-name

# Or for bug fixes:
git checkout -b fix/bug-description
```

### 4. Make Changes

- Write clean, readable code
- Follow coding standards (see below)
- Add comments where necessary
- Test your changes thoroughly

### 5. Test Your Changes

```bash
# Manual testing checklist:
- [ ] Test in multiple browsers
- [ ] Test responsive design
- [ ] Test all CRUD operations
- [ ] Check for console errors
- [ ] Verify database operations
```

## 📝 Coding Standards

### PHP Code Style

```php
<?php
// Use proper indentation (4 spaces)
// Use descriptive variable names
// Add comments for complex logic

class ExampleClass {
    private $propertyName;
    
    public function exampleMethod($parameter) {
        // Method implementation
        if ($condition) {
            // Do something
        }
        
        return $result;
    }
}

// Use prepared statements for SQL
$stmt = $conn->prepare("SELECT * FROM table WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
```

### JavaScript Code Style

```javascript
// Use camelCase for variables and functions
const myVariable = 'value';

function myFunction() {
    // Function implementation
}

// Use arrow functions where appropriate
const callback = () => {
    // Implementation
};

// Add comments for complex logic
// This function does X, Y, and Z
function complexFunction() {
    // Implementation
}

// Use async/await for promises
async function fetchData() {
    try {
        const response = await fetch(url);
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Error:', error);
    }
}
```

### CSS Code Style

```css
/* Use meaningful class names */
/* Follow BEM naming convention if applicable */

.component-name {
    /* Group related properties */
    /* Layout */
    display: flex;
    position: relative;
    
    /* Box model */
    width: 100%;
    padding: 1rem;
    margin: 0 auto;
    
    /* Typography */
    font-size: 1rem;
    color: #333;
    
    /* Visual */
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    
    /* Animation */
    transition: all 0.3s ease;
}

/* Use comments to separate sections */
/* =========================
   Component Name
   ========================= */
```

### HTML Code Style

```html
<!-- Use semantic HTML5 elements -->
<header>
    <nav>
        <ul>
            <li><a href="#">Link</a></li>
        </ul>
    </nav>
</header>

<!-- Use proper indentation -->
<section class="section-name">
    <div class="container">
        <h2>Section Title</h2>
        <p>Section content</p>
    </div>
</section>

<!-- Add meaningful comments -->
<!-- Main content area -->
<main>
    <!-- Content here -->
</main>
```

### SQL Code Style

```sql
-- Use uppercase for SQL keywords
-- Use meaningful table and column names

CREATE TABLE table_name (
    id INT PRIMARY KEY AUTO_INCREMENT,
    column_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add comments for complex queries
-- This query retrieves X joined with Y filtered by Z
SELECT 
    t1.column1,
    t2.column2
FROM table1 t1
INNER JOIN table2 t2 ON t1.id = t2.table1_id
WHERE t1.status = 'active'
ORDER BY t1.created_at DESC;
```

## 📝 Commit Guidelines

### Commit Message Format

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Types

- **feat**: New feature
- **fix**: Bug fix
- **docs**: Documentation changes
- **style**: Code style changes (formatting, etc.)
- **refactor**: Code refactoring
- **perf**: Performance improvements
- **test**: Adding or updating tests
- **chore**: Maintenance tasks

### Examples

```bash
# Good commit messages:
git commit -m "feat(admin): add user role management"
git commit -m "fix(contact): resolve form validation issue"
git commit -m "docs(readme): update installation instructions"
git commit -m "style(css): improve responsive layout"
git commit -m "refactor(auth): simplify login logic"

# Bad commit messages:
git commit -m "fixed stuff"
git commit -m "update"
git commit -m "changes"
```

### Detailed Commit Example

```bash
git commit -m "feat(admin): add project filtering by category

- Add dropdown filter in manage projects page
- Implement AJAX filtering without page reload
- Update project_crud.php to handle filter parameter
- Add CSS styles for filter dropdown

Closes #123"
```

## 🔄 Pull Request Process

### Before Submitting

1. ✅ Update documentation if needed
2. ✅ Test all changes thoroughly
3. ✅ Follow coding standards
4. ✅ Update CHANGELOG.md
5. ✅ Ensure no merge conflicts
6. ✅ Squash commits if needed

### PR Template

```markdown
## Description
Brief description of changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
Describe testing performed

## Screenshots (if applicable)
Add screenshots here

## Checklist
- [ ] Code follows style guidelines
- [ ] Self-review performed
- [ ] Comments added where needed
- [ ] Documentation updated
- [ ] No new warnings generated
- [ ] Tests pass locally
```

### After Submitting

1. **Wait for Review**: Maintainers will review your PR
2. **Respond to Feedback**: Address any requested changes
3. **Update if Needed**: Push additional commits if required
4. **Merge**: Once approved, PR will be merged

## 🐛 Reporting Bugs

### Before Reporting

- Check if bug already reported
- Try to reproduce the bug
- Gather relevant information

### Bug Report Template

```markdown
**Bug Description**
Clear description of the bug

**To Reproduce**
Steps to reproduce:
1. Go to '...'
2. Click on '...'
3. See error

**Expected Behavior**
What should happen

**Screenshots**
If applicable

**Environment**
- OS: [e.g., Windows 10]
- Browser: [e.g., Chrome 120]
- PHP Version: [e.g., 7.4]
- MySQL Version: [e.g., 5.7]

**Additional Context**
Any other relevant information
```

## 💡 Suggesting Features

### Feature Request Template

```markdown
**Feature Description**
Clear description of the feature

**Problem Statement**
What problem does this solve?

**Proposed Solution**
How should this work?

**Alternatives Considered**
Other solutions you've considered

**Additional Context**
Mockups, examples, etc.
```

## 🎨 Design Contributions

### UI/UX Guidelines

- Follow existing design patterns
- Maintain consistent color scheme
- Ensure responsive design
- Test across devices
- Provide mockups or prototypes

### Asset Guidelines

**Images:**
- Format: PNG, JPG, WebP
- Max size: 2MB
- Optimized for web

**3D Models:**
- Format: GLB (preferred)
- Max size: 10MB
- Optimized polygon count

## 📚 Documentation Contributions

### Documentation Standards

- Clear and concise language
- Step-by-step instructions
- Include code examples
- Add screenshots where helpful
- Test all instructions

### Areas Needing Documentation

- API documentation
- Architecture overview
- Deployment guides
- Troubleshooting guides
- Video tutorials

## 🏆 Recognition

Contributors will be:
- Listed in CONTRIBUTORS.md
- Mentioned in release notes
- Acknowledged in README.md

## 📞 Getting Help

**Need help contributing?**
- 📧 Email: support@example.com
- 💬 Discord: [Link to Discord]
- 📖 Docs: [Link to documentation]
- ❓ Issues: [Link to issues]

## 📄 License

By contributing, you agree that your contributions will be licensed under the same license as the project (MIT License).

---

## Thank You! 🙏

Every contribution matters, no matter how small. Thank you for taking the time to contribute to this project!

**Happy Coding! 💻✨**
