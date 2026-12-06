# 🌱 NEEDERS NEST – Frontend README

**Your Need. Your Learning. Your Future.**

A complete, responsive education and skill development platform frontend built with HTML5, CSS3, and JavaScript.

---

## 📂 Project Structure

```
webpage/
├── index.html                    ← Homepage
├── css/
│   └── style.css                 ← Complete styles (all pages)
├── js/
│   └── main.js                   ← All JavaScript functionality
├── images/                       ← Image assets (add your own)
└── pages/
    ├── about.html                ← About Us page
    ├── courses.html              ← All Courses (with filter + search)
    ├── course-detail.html        ← Individual Course Detail page
    ├── training.html             ← Skill Training Programs
    ├── registration.html         ← Student Registration form
    ├── login.html                ← Login page
    ├── student-dashboard.html    ← Student Dashboard
    ├── community.html            ← Community page (WhatsApp groups)
    ├── contact.html              ← Contact Us page
    └── admin-dashboard.html      ← Admin Dashboard UI
```

---

## 🚀 How to Run (Phase 1 – Frontend Only)

Since Phase 1 is **pure HTML/CSS/JavaScript**, no server is needed.

### Option A: Open Directly in Browser (Simplest)
1. Navigate to the `webpage/` folder
2. Double-click `index.html`
3. It opens in your default browser
4. Click through all navigation links

### Option B: Using VS Code Live Server (Recommended)
1. Install [VS Code](https://code.visualstudio.com/)
2. Install the **Live Server** extension
3. Open the `webpage/` folder in VS Code
4. Right-click `index.html` → **Open with Live Server**
5. Browser opens at `http://localhost:5500`

### Option C: Python Local Server
```bash
cd "c:\Users\santh\OneDrive\Desktop\neesed nest ]\webpage"
python -m http.server 8000
# Open http://localhost:8000 in your browser
```

### Option D: Node.js http-server
```bash
npm install -g http-server
cd "c:\Users\santh\OneDrive\Desktop\neesed nest ]\webpage"
http-server -p 8080
# Open http://localhost:8080 in your browser
```

---

## 🎨 Design System

| Element | Value |
|---|---|
| Primary Green | `#009E4F` |
| Dark Charcoal | `#20252B` |
| White | `#FFFFFF` |
| Light Grey | `#F3F4F6` |
| Font | Poppins (Google Fonts) |

---

## 📄 Pages Overview

| Page | File | Features |
|---|---|---|
| **Home** | `index.html` | Hero animation, categories, courses, testimonials, CTA |
| **About** | `pages/about.html` | Story, mission/vision, team, stats |
| **Courses** | `pages/courses.html` | Filter by category, search, 8 course cards |
| **Course Detail** | `pages/course-detail.html` | Tabs, curriculum accordion, reviews, sticky card |
| **Training** | `pages/training.html` | 6 training programs, schedule table, FAQ |
| **Registration** | `pages/registration.html` | Full form with validation |
| **Login** | `pages/login.html` | Demo credentials, password toggle |
| **Dashboard** | `pages/student-dashboard.html` | Stats, enrolled courses, live class schedule |
| **Community** | `pages/community.html` | 6 WhatsApp groups, rules, modal |
| **Contact** | `pages/contact.html` | Contact form, info cards |
| **Admin** | `pages/admin-dashboard.html` | Full admin UI with tables |

---

## ✨ Animations & Interactions

- **Hero**: Fade-up animation, background zoom, counter animation
- **Scroll Reveal**: IntersectionObserver-based reveal on scroll
- **Button Ripple**: Click ripple effect on all `.btn` elements
- **Button Arrow**: Hover arrow slide animation
- **Course Cards**: Hover lift + shadow
- **Category Cards**: Hover color fill animation
- **Progress Bars**: Animated fill on scroll into view
- **Mobile Menu**: Slide-in animation
- **Modals**: Scale + fade animation
- **Navbar**: Scroll shadow + active link highlighting
- **FAQ Accordion**: Smooth expand/collapse
- **Tabs**: Smooth switching
- **Toast Notifications**: Slide-in with auto-dismiss
- **Loading Spinner**: Page load fade-out

---

## 🧪 Demo Credentials (Phase 1 UI only)

| Role | Email | Password |
|---|---|---|
| Student | student@demo.com | password123 |
| Admin | admin@demo.com | admin123 |

> These credentials are for frontend demo only. Real authentication will be added in Phase 2 (PHP/MySQL backend).

---

## 📱 Responsive Breakpoints

| Breakpoint | Layout |
|---|---|
| Desktop (> 1024px) | Full 3-column grids, side-by-side layouts |
| Tablet (768–1024px) | 2-column grids, stacked about/contact |
| Mobile (< 768px) | 1-column, hamburger menu, stacked buttons |
| Small Mobile (< 480px) | Full-width buttons, single column |

---

## ⚙️ Accessibility

- Respects `prefers-reduced-motion` for animations
- Semantic HTML5 elements (`nav`, `section`, `footer`, `main`, `aside`)
- ARIA labels on interactive elements
- Keyboard navigable forms and dropdowns
- Color contrast meets WCAG AA standards

---

## 📋 Phase Checklist

### ✅ Phase 1 – Frontend (COMPLETE)
- [x] Homepage with hero, categories, courses, testimonials, CTA
- [x] About page with team and stats
- [x] Courses page with search and filter
- [x] Course detail page with tabs, curriculum, reviews
- [x] Training programs page with schedules and FAQ
- [x] Student registration page with validation
- [x] Login page with demo credentials
- [x] Student dashboard with progress tracking
- [x] Community page with WhatsApp group cards
- [x] Contact page with form
- [x] Admin dashboard UI with tables and modals
- [x] Responsive design (desktop, tablet, mobile)
- [x] Animations (scroll reveal, hero, buttons, cards)
- [x] Navigation with dropdowns and mobile menu
- [x] Toast notifications
- [x] Loading spinner
- [x] Form validation (client-side)

### ✅ Phase 2–9 – PHP + MySQL Backend (COMPLETE)
- [x] MySQL database (`database/needers_nest.sql`) with 12 tables & seed data
- [x] PDO database connection & protected config (`config/`, `includes/`)
- [x] Student registration, duplicate email check & `password_hash()`
- [x] Login with `password_verify()`, rate limiting (`login_attempts`), & role-based sessions
- [x] MySQL-backed Courses, Category Filtering (`school`, `college`, `adults`), & Enrollment
- [x] User-scoped Student Dashboard & Profile editing
- [x] RBAC-protected Admin Dashboard (`require_role('admin')`)
- [x] Student Feedback & Contact form DB persistence + optional PHPMailer SMTP
- [x] Security hardening: CSRF tokens, `.htaccess` protections, `finfo` upload validation, escaping

---

## 🗄️ Running Full Stack with XAMPP

1. **Start Services**: Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. **Import Database**: Open `http://localhost/phpmyadmin`, click **Import**, and upload `database/needers_nest.sql`. See [database/SETUP_GUIDE.md](database/SETUP_GUIDE.md) for details.
3. **Deploy to `htdocs`**: Copy or link `webpage/` to `C:\xampp\htdocs\needers_nest\`.
4. **Open Website**: Visit `http://localhost/needers_nest/`.
5. **Create Admin Account**: Register via `pages/registration.html`, then run in phpMyAdmin SQL:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
   ```
6. **Optional SMTP Email**: Install PHPMailer via Composer (`composer require phpmailer/phpmailer`) and update `SMTP_ENABLED` / `SMTP_USER` / `SMTP_PASS` in `config/config.php`.

---

## 🔧 Customization

### Change Colors
Edit CSS variables in `css/style.css`:
```css
:root {
  --green:   #009E4F;  /* Primary brand green */
  --charcoal: #20252B; /* Dark text/backgrounds */
  --white:   #FFFFFF;
  --grey:    #F3F4F6;  /* Light backgrounds */
}
```

### Add a New Course
In `pages/courses.html`, duplicate a `.course-card` div and update:
- `data-category` attribute for filtering
- Course image URL, title, description, price, badge

### Update WhatsApp Links
In `pages/admin-dashboard.html`, under WhatsApp Links section, update the placeholder URLs.

---

## 🌐 Browser Support

- Chrome 80+ ✅
- Firefox 75+ ✅
- Safari 13+ ✅
- Edge 80+ ✅
- Mobile Chrome/Safari ✅

---

## 📞 Contact & Support

**Needers Nest EdTech**
- Email: needersnest@gmail.com
- Phone: 8438919677
- Location: Chennai, Tamil Nadu, India

---

*Built with ❤️ for learners across India | © 2026 Needers Nest*

