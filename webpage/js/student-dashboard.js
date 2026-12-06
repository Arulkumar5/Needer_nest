/* =========================================
   NEEDERS NEST - Student Dashboard Integration
   ========================================= */
(function () {
  if (!document.getElementById('studentEnrolledList')) return;

  const isHttp = window.location.protocol === 'http:' || window.location.protocol === 'https:';
  if (!isHttp) return; // Preserve static demo preview when opened directly via file://

  function esc(str) {
    const div = document.createElement('div');
    div.textContent = str == null ? '' : String(str);
    return div.innerHTML;
  }

  async function loadStudentDashboard() {
    try {
      const res = await fetch('../api/student/dashboard.php', { credentials: 'same-origin' });
      if (res.status === 401) {
        window.location.href = 'login.html';
        return;
      }
      const data = await res.json();
      if (!res.ok || !data.ok) return;

      const p = data.profile;
      const stats = data.stats;

      // Update sidebar & greeting
      const fullName = `${p.first_name} ${p.last_name}`.trim();
      const avatar = document.getElementById('studentAvatar');
      const sideName = document.getElementById('studentSidebarName');
      const sideRole = document.getElementById('studentSidebarRole');
      const greetingTitle = document.getElementById('studentGreetingTitle');
      const badgeCourses = document.getElementById('studentCoursesBadge');

      if (avatar) avatar.textContent = (p.first_name || 'S').charAt(0).toUpperCase();
      if (sideName) sideName.textContent = fullName;
      if (sideRole) sideRole.textContent = `Student · ${p.user_category}`;
      if (greetingTitle) greetingTitle.textContent = `Welcome, ${p.first_name}! 👋`;
      if (badgeCourses) badgeCourses.textContent = stats.enrolled_count;

      // Stats
      const sEnrolled = document.getElementById('statEnrolled');
      const sCompleted = document.getElementById('statCompleted');
      const sUpcoming = document.getElementById('statUpcoming');
      const sCerts = document.getElementById('statCerts');
      if (sEnrolled) sEnrolled.textContent = stats.enrolled_count;
      if (sCompleted) sCompleted.textContent = stats.completed_count;
      if (sUpcoming) sUpcoming.textContent = stats.upcoming_count;
      if (sCerts) sCerts.textContent = stats.certificate_count;

      // Enrolled Courses
      const enrolledList = document.getElementById('studentEnrolledList');
      if (enrolledList) {
        if (!data.enrollments.length) {
          enrolledList.innerHTML = `
            <div style="padding:18px;background:var(--grey);border-radius:var(--radius);text-align:center;">
              <p style="font-size:0.9rem;color:var(--grey-mid);margin-bottom:12px;">You have not enrolled in any courses yet.</p>
              <a href="courses.html" class="btn btn-primary btn-sm">Explore Courses →</a>
            </div>`;
        } else {
          enrolledList.innerHTML = data.enrollments.map(en => `
            <div class="enrolled-item">
              <div class="enrolled-thumb">📚</div>
              <div class="enrolled-info">
                <div class="enrolled-name">${esc(en.title)}</div>
                <div class="enrolled-progress">
                  <div class="ep-bar"><div class="ep-fill" style="width:${Number(en.progress_percent)}%"></div></div>
                  <span class="ep-pct">${Number(en.progress_percent)}%</span>
                </div>
              </div>
              <a href="course-detail.html?id=${Number(en.course_id)}" class="btn btn-primary btn-sm">${en.status === 'completed' ? 'Review' : 'Continue'}</a>
            </div>
          `).join('');
        }
      }

      // Upcoming Classes & Learning Materials
      const classesList = document.getElementById('studentClassesList');
      if (classesList) {
        if (!data.upcoming_classes.length) {
          classesList.innerHTML = '<p style="font-size:0.88rem;color:var(--grey-mid);">No upcoming classes scheduled yet for your enrolled courses.</p>';
        } else {
          classesList.innerHTML = data.upcoming_classes.map(cl => `
            <div style="display:flex;gap:14px;align-items:center;padding:14px;background:var(--green-light);border-radius:var(--radius);border-left:4px solid var(--green)">
              <div>
                <div style="font-weight:700;font-size:0.9rem;color:var(--charcoal)">${esc(cl.class_title)} — ${esc(cl.course_title)}</div>
                <div style="font-size:0.8rem;color:var(--grey-mid)">${esc(cl.class_date)} · ${esc(cl.start_time)} · ${Number(cl.duration_minutes)} min${cl.trainer_name ? ' · ' + esc(cl.trainer_name) : ''}</div>
              </div>
              <div style="margin-left:auto;display:flex;gap:6px;">
                ${cl.material_url ? `<a href="${esc(cl.material_url)}" target="_blank" rel="noopener" class="btn btn-outline-green btn-sm">Notes</a>` : ''}
                ${cl.meeting_link ? `<a href="${esc(cl.meeting_link)}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Join</a>` : ''}
              </div>
            </div>
          `).join('');
        }
      }

      // Certificates
      const certBox = document.getElementById('studentCertificatesBox');
      if (certBox) {
        if (!data.certificates.length) {
          certBox.innerHTML = '<p style="font-size:0.88rem;color:var(--grey-mid);">Complete a course to earn your NEEDERS NEST certificate.</p>';
        } else {
          certBox.innerHTML = data.certificates.map(cert => `
            <div style="background:linear-gradient(135deg,var(--charcoal),#1a4a2e);border-radius:var(--radius);padding:22px;text-align:center;color:white;margin-bottom:12px;">
              <div style="font-size:1.8rem;margin-bottom:6px">🎓</div>
              <div style="font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.65)">Certificate · ${esc(cert.certificate_code)}</div>
              <div style="font-size:1.05rem;font-weight:800;margin:6px 0">${esc(cert.course_title)}</div>
            </div>
          `).join('');
        }
      }

      // Announcements
      const annBox = document.getElementById('studentAnnouncementsList');
      if (annBox && data.announcements.length) {
        annBox.innerHTML = data.announcements.map(a => `
          <div style="padding:14px;border-radius:var(--radius);background:var(--grey);border-left:4px solid var(--green)">
            <div style="font-size:0.85rem;font-weight:700;color:var(--charcoal);margin-bottom:4px">${esc(a.title)}</div>
            <div style="font-size:0.8rem;color:var(--grey-mid)">${esc(a.content)}</div>
            <div style="font-size:0.75rem;color:var(--green);margin-top:6px">Posted: ${esc(a.created_at)}</div>
          </div>
        `).join('');
      }

      // Pre-fill profile modal if present
      const profForm = document.getElementById('studentProfileForm');
      if (profForm) {
        profForm.first_name.value = p.first_name || '';
        profForm.last_name.value = p.last_name || '';
        profForm.mobile.value = p.mobile || '';
        profForm.user_category.value = p.user_category || 'school';
      }
    } catch (_) {}
  }

  document.getElementById('studentProfileForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    try {
      const token = typeof fetchCsrfToken === 'function' ? await fetchCsrfToken() : '';
      const res = await fetch('../api/student/profile.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': token },
        body: JSON.stringify({
          first_name: this.first_name.value.trim(),
          last_name: this.last_name.value.trim(),
          mobile: this.mobile.value.trim(),
          user_category: this.user_category.value
        })
      });
      const data = await res.json();
      if (res.ok && data.ok) {
        showToast('Profile updated!', 'success');
        closeModal('studentProfileModal');
        loadStudentDashboard();
      } else {
        showToast(data.error || 'Could not update profile.', 'error');
      }
    } catch (_) {
      showToast('Failed to update profile.', 'error');
    }
  });

  loadStudentDashboard();
})();
