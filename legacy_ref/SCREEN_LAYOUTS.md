# OJT System - Screen Layouts

## Shared
- **Header:** OJT System logo, user name + role badge, logout.
- **Flash alerts:** success/error banners at top of content.
- **Tables:** sortable columns, pagination (25/page), action buttons per row.

---

## STUDENT

### 1. Dashboard (`student/dashboard.php`)
- Role badge + "Welcome, {first_name}"
- Status chip: Applied / Placed / Ongoing / Completed / None
- Placement summary card (if placed): company, schedule, required hours, hours logged
- Quick actions: Browse sites, Daily log, Requirements, Report concern
- Upcoming deadlines (from announcements)

### 2. Site Directory (`student/sites.php`)
- Filters: course (dropdown), location (text), allowance (toggle), available slots (toggle)
- Card list of non-archived sites: company, contact, address, schedule, allowance amount, accepted courses, slots filled/total, tasks preview, notes excerpt
- "View details" -> site details page

### 3. Site Details (`student/site_details.php?id=X`)
- Full site record: contact, address, schedule, allowance, MOA status/validity, tasks & tools, notes from past batches
- Accepted courses badge row
- Slots status (open/full)
- "Apply / Set preference" button (if not already applied this term)

### 4. My Application (`student/application.php`)
- Application status chip + applied date
- Chosen site summary (site, batch, term)
- CDC review notes (if any)
- "Withdraw / Edit preference" (while status = applied)

### 5. My Placement (`student/placement.php`)
- Company name, contact, schedule, required hours, start/end dates (from batch)
- Hours logged vs required (progress bar)
- DTR upload section (week/month) + verification status
- "Report a concern" link

### 6. Requirements (`student/requirements.php`)
- Checklist: requirement name, status badge (missing/submitted/approved/rejected), file upload for missing items, submitted file link, reminder note
- CDC reminder banner if items missing near deadline

### 7. Daily Log (`student/daily_log.php`)
- Date picker (default today)
- Time In / Out inputs -> auto-calculate hours
- Category tags (multi-select chips), notes, optional photo upload
- "Save entry" (works offline; syncs on reconnect)
- Log history table below (date, hours, tags, edit/delete)

### 8. Weekly Summary (`student/weekly_summary.php`)
- Week selector
- Total hours, daily breakdown, task mix by category (chart/table)
- Export/print option

### 9. Report Builder (`student/report_builder.php`)
- Draft narrative report template (intro, tasks performed, skills gained, challenges, conclusion)
- Auto-populate hours + task mix from weekly summary
- Save draft / export to PDF/Word

### 10. Concerns (`student/concerns.php`)
- Form: title, description, optional photo -> status "received"
- List of own concerns with status + CDC response
- Private note toggle (not sent to CDC)

---

## CDC

### 1. Dashboard (`cdc/dashboard.php`)
- KPI cards: total sites, active sites, total students, placed, ongoing, completed, open applications
- Alerts: students with no logs for N days, task-course mismatches, missing requirements
- Recent announcements

### 2. Sites - List & Form (`cdc/sites.php`, `cdc/site_form.php`)
- List: company, contact, courses, slots, MOA status, archived toggle, edit/archive actions
- Form: all site directory fields + accepted courses multi-select

### 3. Slots & Batches (`cdc/slots.php`)
- Batch selector (open/closed terms)
- Per site: total slots, filled slots, status badge, "close site" action
- Open slots per term UI

### 4. Applications (`cdc/applications.php`)
- Table: student, course, site, batch, status, applied date
- Actions: approve & assign, reject (with reason), let student choose from approved sites
- Bulk approve option

### 5. Students (`cdc/students.php`)
- Table: student, course, status (applied/placed/ongoing/completed), site, hours logged
- Filter by status / course

### 6. Requirements (`cdc/requirements.php`, `cdc/requirement_form.php`)
- Define checklist per batch (name, description, required, sort order)
- Per-student requirement matrix: mark submitted/approved/rejected, upload evidence, notes
- Send reminder action (email/flash)

### 7. Monitoring (`cdc/monitoring.php`)
- Hours progress per student (bar + % complete)
- Students with no logs for several days (list)
- Task-course mismatch list (placement site courses vs student course)

### 8. Concerns (`cdc/concerns.php`)
- Queue table: student, title, status (received/being_handled/resolved), created date
- Open concern -> view details, update status, record response

### 9. Announcements (`cdc/announcements.php`, `cdc/announcement_form.php`)
- Form: title, content, target audience (all students / one course), expiry
- List with edit/archive

### 10. Reports (`cdc/reports.php`)
- Placements per site per term (table)
- Completion status per batch (for compliance/reporting)
- Export CSV

---

## AUTH (shared)
- `login.php` - email/password, role inferred from account
- `logout.php`

---

## BUILD ORDER MAP
1. **MVP:** login/roles, CDC site directory (sites list/form/archive), student browsing (directory + details), placement profile, daily log, hours dashboard
2. **Next:** applications & placement, requirements tracking, DTR upload & verification
3. **Then:** weekly summary, report builder, announcements
4. **Later:** concerns queue, post-OJT site ratings, reports, supervisor links
