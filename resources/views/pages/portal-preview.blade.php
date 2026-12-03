@extends('layouts.master')

@section('title', 'Student & Staff Dashboard Demonstration — Clean Pathways Portal')
@section('description', 'Interactive prototype demonstration of the Clean Pathways HIPAA-compliant Student Dashboard, Curfew Alert System, Curriculum & Financial Planner.')
@section('active', 'portal-preview')

@section('content')
<main style="padding: 40px 0 80px;">
    <div class="container">
      
      <!-- Auth + Role Banner (Module 3) -->
      <div style="background: #eef2ff; border: 1px solid #c7d2fe; border-radius: var(--radius-lg); padding: 20px 24px; margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 14px;">
          <div>
            <span style="display: inline-block; font-size: 0.75rem; font-weight: 700; color: #4338ca; text-transform: uppercase; background: #e0e7ff; padding: 2px 8px; border-radius: 4px; margin-bottom: 4px;">Authenticated Portal Session</span>
            <h2 style="font-size: 1.35rem; color: #1e1b4b; margin: 0;">Clean Pathways Portal</h2>
            <p style="font-size: 0.875rem; color: #4338ca; margin: 4px 0 0;">
              Signed in as
              <strong>{{ $portalUser?->full_name ?: $portalUser?->name }}</strong>
              ({{ $portalUser?->role }}) — {{ $portalUser?->email }}
            </p>
            <p style="font-size: 0.75rem; color: #6366f1; margin: 6px 0 0;">
              UI role switcher below is for prototype screens only. Saving site settings requires a real <strong>director</strong> session.
            </p>
          </div>
          <form method="POST" action="{{ route('logout') }}" id="portalLogoutForm">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-blue">Sign out</button>
          </form>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 0.8125rem; font-weight: 600; color: #4338ca;">Preview UI as:</span>
          <div class="portal-role-switch">
            <button class="portal-role-btn active" data-portal-role="student">Student View</button>
            <button class="portal-role-btn" data-portal-role="director">Director / Staff View</button>
            <button class="portal-role-btn" data-portal-role="board" style="color: #4f46e5; font-weight: 700;">Board Member View</button>
            <button class="portal-role-btn" data-portal-role="mentor">Mentor View</button>
            <button class="portal-role-btn" data-portal-role="probation">Probation View</button>
            <button class="portal-role-btn" data-portal-role="partner">Clinical Partner View</button>
          </div>
        </div>
      </div>

      <script>
        window.CP_PORTAL_USER = @json($portalUser?->toPortalArray());
      </script>

      <!-- Main Dashboard Prototype Container -->
      <div class="portal-container">
        
        <!-- Top App Bar -->
        <div class="portal-nav-bar">
          <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 38px; height: 38px; background: var(--color-accent); color: var(--color-primary-dark); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 800;">
              CP
            </div>
            <div>
              <div style="font-weight: 700; font-size: 1rem; color: #fff;">Clean Pathways Recovery Portal</div>
              <div style="font-size: 0.75rem; color: #cbd5e1;" id="portalUserRoleBadge">Student Resident View (John D. — Phase 2)</div>
            </div>
          </div>

          <div style="display: flex; align-items: center; gap: 16px;">
            <span class="status-badge-live badge-compliant" id="curfewStatusDisplay">
              🟢 GPS Location Active • Curfew: 10:00 PM (Compliant)
            </span>
          </div>
        </div>

        <!-- Sidebar + Content Body -->
        <div class="portal-grid-layout">
          
          <!-- Sidebar Navigation -->
          <aside class="portal-sidebar">
            <ul class="portal-sidebar-menu">
              <li class="portal-menu-item active" data-tab="tabCurriculum">
                <span>📚</span> Curriculum & Education
              </li>
              <li class="portal-menu-item staff-feature" data-tab="tabCourseManager" style="color: #166534;">
                <span>📋</span> Coursework & Bulk Enrollment
              </li>
              <li class="portal-menu-item staff-feature" data-tab="tabUserPermissions" style="color: #4338ca;">
                <span>👥</span> User Profiles & Permissions
              </li>
              <li class="portal-menu-item" data-tab="tabEmployment">
                <span>💼</span> Employment Tracking
              </li>
              <li class="portal-menu-item" data-tab="tabBudget">
                <span>💰</span> Financial Budget Module
              </li>
              <li class="portal-menu-item" data-tab="tabJournal">
                <span>✍️</span> Reflection & Journaling
              </li>
              <li class="portal-menu-item" data-tab="tabFamilySupport">
                <span>👨‍👩‍👦</span> Family & Support Network
              </li>
              <li class="portal-menu-item" data-tab="tabMessages">
                <span>💬</span> Secure Communications
              </li>
              <li class="portal-menu-item partner-only" data-tab="tabPartnerPortal" style="display: none; color: #0284c7;">
                <span>🏥</span> Partner 2-Way Portal
              </li>
              <li class="portal-menu-item director-only" data-tab="tabSafetyTracking" style="display: none; color: #b91c1c;">
                <span>🚨</span> Location & Curfew Alerts
              </li>
              <li class="portal-menu-item director-only" data-tab="tabSecurityAudit" style="display: none; color: #0f766e;">
                <span>🛡️</span> Security & Compliance Hub
              </li>
              <li class="portal-menu-item board-only" data-tab="tabBoardPortal" style="display: none; color: #4338ca;">
                <span>🏛️</span> Board of Directors
              </li>
            </ul>
          </aside>

          <!-- Content Body -->
          <div class="portal-content-body">
            
            <!-- TAB 1: Curriculum & Education (Requirement 4B, 4C, 4D, Document 1 & 2) -->
            <div class="portal-tab-section" id="tabCurriculum">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                <div>
                  <h3 style="margin-bottom: 4px;">Curriculum & Discipleship Studies (GSNL)</h3>
                  <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">Group Studies for New Life in Christ • Overall Course Progress: 68% Completed</p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <button type="button" class="btn btn-sm btn-outline-blue" id="btnOpenUploadModal">
                    📄 Upload Document
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-blue director-only" id="btnOpenCurriculumEditor" style="display: none;">
                    ✏️ Staff Curriculum Editor
                  </button>
                  <button type="button" class="btn btn-sm btn-accent" id="btnOpenCertificateModal">
                    🎓 Certificate of Completion
                  </button>
                </div>
              </div>

              <div style="background: #f1f5f9; height: 10px; border-radius: var(--radius-full); overflow: hidden; margin-bottom: 24px;">
                <div style="background: var(--color-accent); width: 68%; height: 100%;"></div>
              </div>

              <!-- GSNL 5 Studies Navigation Tabs (Document 2) -->
              <div class="curriculum-studies-tabs" id="curriculumStudiesTabs">
                <button type="button" class="study-tab-pill active" data-study="1">Study 1: How Can I Know I’m a Christian?</button>
                <button type="button" class="study-tab-pill" data-study="2">Study 2: A Quick Look at the Bible</button>
                <button type="button" class="study-tab-pill" data-study="3">Study 3: Attitudes</button>
                <button type="button" class="study-tab-pill" data-study="4">Study 4: Temptation</button>
                <button type="button" class="study-tab-pill" data-study="5">Study 5: Successful Christian Living</button>
              </div>

              <!-- Active Study Details Container (Populated dynamically & initially with Study 1) -->
              <div class="study-detail-box" id="studyDetailBox">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                  <div>
                    <span style="font-size: 0.75rem; font-weight: 700; color: #16a34a; background: #dcfce7; padding: 2px 8px; border-radius: 4px;" id="currentStudyBadge">STUDY 1 • IN PROGRESS</span>
                    <h3 style="margin: 8px 0 4px; color: var(--color-primary);" id="currentStudyTitle">How can I know I’m a Christian?</h3>
                    <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;" id="currentStudySubtitle">Developing a personal relationship with God • Student Manual (reading) & Guide (writing)</p>
                  </div>
                  <div style="text-align: right;">
                    <span style="font-size: 0.8125rem; font-weight: 600; color: var(--color-primary);">Due Date: Ongoing</span>
                  </div>
                </div>

                <!-- Chapters & Lessons Grid -->
                <div class="curriculum-section-title"><span>📖</span> Course Lessons & Chapters</div>
                <div class="lesson-list-grid" id="currentStudyLessonsGrid">
                  <div class="lesson-item-card completed">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem;">Lesson 1: Commitment of the Mind and Will</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Chapter 1: How does a person become a Christian?</div>
                    </div>
                    <span style="color: #16a34a; font-weight: 700; font-size: 0.8125rem;">✓ Done</span>
                  </div>
                  <div class="lesson-item-card completed">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem;">Lesson 2: Commitment of the Emotions</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Chapter 1: How does a person become a Christian?</div>
                    </div>
                    <span style="color: #16a34a; font-weight: 700; font-size: 0.8125rem;">✓ Done</span>
                  </div>
                  <div class="lesson-item-card">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem;">Lesson 3: The Bible and the Holy Spirit</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Chapter 2: Where can I look to find evidence?</div>
                    </div>
                    <span style="color: #2563eb; font-weight: 700; font-size: 0.75rem;">Due Fri</span>
                  </div>
                  <div class="lesson-item-card">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem;">Lesson 4: Changes in Your Life</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Chapter 2: Where can I look to find evidence?</div>
                    </div>
                    <span style="color: #64748b; font-size: 0.75rem;">Next Wk</span>
                  </div>
                  <div class="lesson-item-card">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem;">Lesson 5: Personal Relationship (Part 1)</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Chapter 3: My relationship with Jesus Christ</div>
                    </div>
                    <span style="color: #64748b; font-size: 0.75rem;">Upcoming</span>
                  </div>
                  <div class="lesson-item-card">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem;">Lesson 6: Personal Relationship (Part 2)</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Chapter 3: My relationship with Jesus Christ</div>
                    </div>
                    <span style="color: #64748b; font-size: 0.75rem;">Upcoming</span>
                  </div>
                  <div class="lesson-item-card">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem;">Lesson 7: Causes of Doubts</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Chapter 4: Doubts about being a Christian</div>
                    </div>
                    <span style="color: #64748b; font-size: 0.75rem;">Upcoming</span>
                  </div>
                  <div class="lesson-item-card">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem;">Lesson 8: Getting Rid of Doubts (Part 1)</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Chapter 4: Doubts about being a Christian</div>
                    </div>
                    <span style="color: #64748b; font-size: 0.75rem;">Upcoming</span>
                  </div>
                  <div class="lesson-item-card">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem;">Lesson 9: Getting Rid of Doubts (Part 2)</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Chapter 4: Doubts about being a Christian</div>
                    </div>
                    <span style="color: #64748b; font-size: 0.75rem;">Upcoming</span>
                  </div>
                  <div class="lesson-item-card" style="border: 1.5px dashed #3b82f6;">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">Lesson 10: Comprehensive Test</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">Final Course Assessment</div>
                    </div>
                    <span style="color: #d97706; font-weight: 700; font-size: 0.75rem;">Pending</span>
                  </div>
                </div>

                <!-- Memory Verses & Quizzes (Document 2) -->
                <div class="curriculum-section-title"><span>🧠</span> Memory Verses, Quizzes & Projects</div>
                <div style="margin-bottom: 16px;" id="currentStudyVerses">
                  <div class="quiz-verse-pill">📝 Quiz 1: 8 facts on pages 5&6 (Lesson 2)</div>
                  <div class="quiz-verse-pill">📜 Quiz 2: Romans 8:16 (Lesson 3)</div>
                  <div class="quiz-verse-pill">📜 Quiz 3: John 1:12 (Lesson 4)</div>
                  <div class="quiz-verse-pill">📜 Quiz 4: James 1:5-6 (Lesson 7)</div>
                </div>
              </div>

              <!-- Achievement Badges Showcase (Document 2) -->
              <div class="card" style="padding: 24px; margin-bottom: 28px; background: #ffffff;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                  <div>
                    <h4 style="margin: 0; font-size: 1.1rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
                      <span>🏅</span> Discipleship Achievement Badges
                    </h4>
                    <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
                      Earned milestones displayed on student/staff portal and community newsfeed.
                    </p>
                  </div>
                  <span class="status-badge-live badge-compliant">3 Badges Earned</span>
                </div>

                <div class="badges-grid">
                  <div class="badge-item-card earned">
                    <div class="badge-icon-box">🛡️</div>
                    <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">Mind & Will</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Study 1 Foundations</div>
                    <button type="button" class="badge-share-btn shared" data-badge-name="Mind & Will">✓ Shared on Feed</button>
                  </div>

                  <div class="badge-item-card earned">
                    <div class="badge-icon-box">📖</div>
                    <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">Memory Master</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Romans 8:16 & John 1:12</div>
                    <button type="button" class="badge-share-btn shared" data-badge-name="Memory Master">✓ Shared on Feed</button>
                  </div>

                  <div class="badge-item-card earned">
                    <div class="badge-icon-box">🌱</div>
                    <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">Attitude Renewal</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Study 3 Character</div>
                    <button type="button" class="badge-share-btn" data-badge-name="Attitude Renewal">Share to Feed</button>
                  </div>

                  <div class="badge-item-card">
                    <div class="badge-icon-box">⚡</div>
                    <div style="font-weight: 700; font-size: 0.875rem; color: var(--text-muted);">Overcoming</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Study 4 Temptation</div>
                    <span style="font-size: 0.75rem; color: #94a3b8; display: block; margin-top: 10px;">In Progress</span>
                  </div>

                  <div class="badge-item-card">
                    <div class="badge-icon-box">🏆</div>
                    <div style="font-weight: 700; font-size: 0.875rem; color: var(--text-muted);">GSNL Graduate</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">All 5 Studies</div>
                    <span style="font-size: 0.75rem; color: #94a3b8; display: block; margin-top: 10px;">Locked</span>
                  </div>
                </div>
              </div>

              <!-- Education Questions (Requirement 4C) -->
              <div class="card" style="background: var(--color-primary-subtle); padding: 20px; margin-bottom: 28px;">
                <h4 style="color: var(--color-primary); margin-bottom: 8px;">Education & GED Tracking Status</h4>
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                  <div>
                    <strong>High School Diploma or GED:</strong> Verified on file (Layton High School)
                  </div>
                  <span class="status-badge-live badge-compliant">✓ Verified</span>
                </div>
                <hr style="margin: 12px 0; border: none; border-top: 1px solid rgba(20,30,130,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                  <div>
                    <strong>FAFSA / Vocational College Progress:</strong> Appointment scheduled with Case Manager
                  </div>
                  <span class="btn btn-sm btn-blue">Schedule Counseling</span>
                </div>
              </div>

              <!-- Submitted Coursework & Verification Documents (Requirement 4D) -->
              <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                  <h4 style="margin: 0; font-size: 1.05rem; color: var(--color-primary);">Submitted Coursework & Verification Documents</h4>
                  <span style="font-size: 0.8125rem; color: var(--text-muted);" id="uploadedDocCount">3 Documents On File</span>
                </div>
                <div class="card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color);">
                  <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;" id="studentDocumentsTable">
                      <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid var(--border-color); text-align: left;">
                          <th style="padding: 12px 16px;">Document Name</th>
                          <th style="padding: 12px 16px;">Category</th>
                          <th style="padding: 12px 16px;">Date Uploaded</th>
                          <th style="padding: 12px 16px;">Status</th>
                          <th style="padding: 12px 16px; text-align: right;">Action</th>
                        </tr>
                      </thead>
                      <tbody id="studentDocumentsTbody">
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                          <td style="padding: 12px 16px; font-weight: 600;">
                            <span style="margin-right: 8px;">📑</span> Module_2_Emotional_Regulation.pdf
                            <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">1.8 MB • Homework Submission</div>
                          </td>
                          <td style="padding: 12px 16px;"><span class="doc-pill-category">Homework</span></td>
                          <td style="padding: 12px 16px; color: var(--text-muted);">Sep 22, 2026</td>
                          <td style="padding: 12px 16px;"><span class="status-badge-live badge-compliant">✓ Approved</span></td>
                          <td style="padding: 12px 16px; text-align: right;">
                            <button type="button" class="btn btn-sm btn-outline-blue view-doc-btn" data-doc-title="Module 2: Emotional Regulation Worksheet" data-doc-file="Module_2_Emotional_Regulation.html" data-doc-cat="Homework" data-doc-date="Sep 22, 2026" data-doc-status="Approved by Executive Director">Preview</button>
                          </td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                          <td style="padding: 12px 16px; font-weight: 600;">
                            <span style="margin-right: 8px;">⚖️</span> Davis_County_Probation_Checkin_Aug.pdf
                            <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">940 KB • Compliance Proof</div>
                          </td>
                          <td style="padding: 12px 16px;"><span class="doc-pill-category">Court / Probation</span></td>
                          <td style="padding: 12px 16px; color: var(--text-muted);">Aug 30, 2026</td>
                          <td style="padding: 12px 16px;"><span class="status-badge-live badge-compliant">✓ Verified</span></td>
                          <td style="padding: 12px 16px; text-align: right;">
                            <button type="button" class="btn btn-sm btn-outline-blue view-doc-btn" data-doc-title="Davis County Probation Monthly Check-in" data-doc-file="Davis_County_Probation_Checkin_Aug.html" data-doc-cat="Court Compliance" data-doc-date="Aug 30, 2026" data-doc-status="Verified On File">Preview</button>
                          </td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                          <td style="padding: 12px 16px; font-weight: 600;">
                            <span style="margin-right: 8px;">💼</span> Distribution_Center_Paystub_Wk37.pdf
                            <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">520 KB • Employment Verification</div>
                          </td>
                          <td style="padding: 12px 16px;"><span class="doc-pill-category">Employment</span></td>
                          <td style="padding: 12px 16px; color: var(--text-muted);">Sep 15, 2026</td>
                          <td style="padding: 12px 16px;"><span class="status-badge-live badge-compliant">✓ Verified</span></td>
                          <td style="padding: 12px 16px; text-align: right;">
                            <button type="button" class="btn btn-sm btn-outline-blue view-doc-btn" data-doc-title="Employment Hours & Paystub Verification" data-doc-file="Distribution_Center_Paystub_Wk37.html" data-doc-cat="Employment Verification" data-doc-date="Sep 15, 2026" data-doc-status="Verified by Staff">Preview</button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <!-- TAB 2: Employment Tracking (Requirement 4E, Document 1) -->
            <div class="portal-tab-section" id="tabEmployment" style="display: none;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                <div>
                  <h3 style="margin-bottom: 4px;">Employment & Job Search Log</h3>
                  <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">Track applications, interviews, employer visits, and earnings.</p>
                </div>
                <button type="button" class="btn btn-sm btn-accent" id="btnOpenLogAppModal">+ Log New Application</button>
              </div>

              <!-- Quick Job Search Links (Document 1: Indeed, LinkedIn, Utah Dept of Workforce Services) -->
              <div class="card" style="padding: 16px 20px; margin-bottom: 20px; background: var(--color-primary-subtle); border-color: rgba(20,30,130,0.15);">
                <div style="font-weight: 700; color: var(--color-primary); font-size: 0.875rem; margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                  <span>🚀</span> Verified Job Search Quick Links (Davis County & Utah):
                </div>
                <div class="quick-job-links-wrap">
                  <a href="https://www.indeed.com/jobs?l=Davis+County%2C+UT" target="_blank" rel="noopener noreferrer" class="job-quick-link">
                    <span>💼</span> Indeed Job Search ↗
                  </a>
                  <a href="https://www.linkedin.com/jobs" target="_blank" rel="noopener noreferrer" class="job-quick-link">
                    <span>🔗</span> LinkedIn Jobs ↗
                  </a>
                  <a href="https://jobs.utah.gov/" target="_blank" rel="noopener noreferrer" class="job-quick-link" style="border-color: #82D200; background: #f0fdf4;">
                    <span>🏛️</span> Utah Dept of Workforce Services (jobs.utah.gov) ↗
                  </a>
                </div>
              </div>

              <div class="card" style="padding: 20px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                  <h4 style="color: var(--color-primary); margin: 0;">Current Employment Status: Employed (Part-Time)</h4>
                  <span class="status-badge-live badge-compliant">Active Employment</span>
                </div>
                <p style="font-size: 0.875rem; color: var(--text-body); margin: 0;">
                  <strong>Employer:</strong> Davis County Distribution Center • <strong>Role:</strong> Inventory Specialist<br>
                  <strong>Pay Rate:</strong> $18.50/hr • <strong>Schedule:</strong> Mon–Thu 7:00 AM – 3:30 PM (Compliant with Curfew)
                </p>
              </div>

              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h4 style="margin: 0; font-size: 1.05rem; color: var(--color-primary);">Application & Interview History</h4>
                <span style="font-size: 0.8125rem; color: var(--text-muted);" id="appsCountBadge">2 Applications Logged</span>
              </div>
              <div class="card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color);">
                <div style="overflow-x: auto;">
                  <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;" id="employmentTable">
                    <thead>
                      <tr style="background: #f8fafc; text-align: left; border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 12px 16px;">Employer</th>
                        <th style="padding: 12px 16px;">Role</th>
                        <th style="padding: 12px 16px;">Applied Date</th>
                        <th style="padding: 12px 16px;">Status</th>
                        <th style="padding: 12px 16px;">Follow-up / Notes</th>
                      </tr>
                    </thead>
                    <tbody id="employmentTbody">
                      <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 12px 16px; font-weight: 600;">Kaysville Landscaping Co.</td>
                        <td style="padding: 12px 16px;">Crew Member ($17.50/hr)</td>
                        <td style="padding: 12px 16px;">Sept 12, 2026</td>
                        <td style="padding: 12px 16px;"><span class="status-badge-live badge-alert-soft">Interview Completed</span></td>
                        <td style="padding: 12px 16px; color: var(--text-muted);">Thank-you note sent • Follow-up Fri</td>
                      </tr>
                      <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 12px 16px; font-weight: 600;">Wasatch Logistics Hub</td>
                        <td style="padding: 12px 16px;">Forklift Operator ($19.00/hr)</td>
                        <td style="padding: 12px 16px;">Sept 05, 2026</td>
                        <td style="padding: 12px 16px;"><span class="status-badge-live badge-compliant">Offer Accepted</span></td>
                        <td style="padding: 12px 16px; color: var(--text-muted);">Logged with Case Manager</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- TAB 3: Financial Planning & Budget Module (Requirement 4F, Document 1) -->
            <div class="portal-tab-section" id="tabBudget" style="display: none;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                <div>
                  <h3 style="margin-bottom: 4px;">Student Financial Planning & Budget Calculator</h3>
                  <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">
                    Manage program fees, debt obligations, child support, and build emergency savings.
                  </p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <button type="button" class="btn btn-sm btn-outline-blue" id="btnAddCustomBudgetLine">
                    + Add Custom Line
                  </button>
                  <button type="button" class="btn btn-sm btn-accent" id="btnExportBudgetCsv">
                    📊 Download to Excel (CSV)
                  </button>
                </div>
              </div>

              <div class="grid-2">
                <div>
                  <h4 style="font-size: 1rem; color: var(--color-primary); margin-bottom: 12px;">Monthly Income & Expenses</h4>
                  
                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem;">Estimated Monthly Net Pay ($)</label>
                    <input type="number" id="budgetIncome" class="form-control budget-calc-input" value="2200">
                  </div>

                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem;">Clean Pathways Program Fee ($)</label>
                    <input type="number" id="budgetFee" class="form-control budget-calc-input" value="450">
                  </div>

                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem;">Car Payment & Fuel ($)</label>
                    <input type="number" id="budgetCar" class="form-control budget-calc-input" value="300">
                  </div>

                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem;">Auto & Health Insurance ($)</label>
                    <input type="number" id="budgetInsurance" class="form-control budget-calc-input" value="120">
                  </div>

                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem;">Child Support / Garnishments ($)</label>
                    <input type="number" id="budgetChildSupport" class="form-control budget-calc-input" value="350">
                  </div>

                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem;">Credit Cards / Restitution ($)</label>
                    <input type="number" id="budgetDebt" class="form-control budget-calc-input" value="150">
                  </div>

                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem;">Personal Needs & Miscellaneous ($)</label>
                    <input type="number" id="budgetMisc" class="form-control budget-calc-input" value="180">
                  </div>

                  <!-- Container for Custom Added Lines (Document 1) -->
                  <div id="customBudgetLinesContainer"></div>
                </div>

                <div>
                  <div class="card" style="background: #f8fafc; border: 2px solid var(--color-primary); padding: 24px;">
                    <h4 style="color: var(--color-primary); margin-bottom: 16px;">Monthly Financial Health Summary</h4>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                      <span>Total Income:</span>
                      <strong id="calcTotalIncome" style="color: #16a34a;">$2,200.00</strong>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                      <span>Total Living Expenses:</span>
                      <strong id="calcTotalExpenses" style="color: #dc2626;">$1,550.00</strong>
                    </div>

                    <hr style="margin: 14px 0; border: none; border-top: 1px solid var(--border-color);">

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                      <span style="font-weight: 700; font-size: 1.05rem;">Projected Monthly Savings:</span>
                      <strong id="calcNetSavings" style="font-size: 1.5rem; font-family: var(--font-heading); color: #16a34a;">$650.00</strong>
                    </div>

                    <div style="background: #ecfdf5; border: 1px solid #10b981; border-radius: var(--radius-md); padding: 12px; font-size: 0.8125rem; color: #065f46; margin-bottom: 16px;">
                      ✓ Budget verified with Case Manager. Excess funds automatically deposited to resident savings account for post-graduation independent housing.
                    </div>

                    <button type="button" class="btn btn-sm btn-outline-blue" id="btnDownloadSpreadsheet" style="width: 100%; text-align: center;">
                      📥 Download Excel Report for Banking
                    </button>
                  </div>
                </div>
              </div>

              <!-- Direct Deposit, Second-Chance Banking & Custodial Income Management Hub (Executive Director Update) -->
              <div class="card" style="margin-top: 32px; border: 1.5px solid #cbd5e1; background: #ffffff; padding: 28px; box-shadow: var(--shadow-sm);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
                  <div>
                    <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 6px;">
                      <span style="background: #e0e7ff; color: #4338ca; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                        INCOME MANAGEMENT SERVICE
                      </span>
                      <span style="background: #fef3c7; color: #92400e; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                        PRISON TRANSITION & HALFWAY HOUSE COMPLIANCE
                      </span>
                    </div>
                    <h4 style="font-size: 1.25rem; color: var(--color-primary); margin: 0 0 4px;">
                      🏦 Direct Deposit, Chime Banking & Custodial Funds Ledger
                    </h4>
                    <p style="font-size: 0.84rem; color: var(--text-muted); margin: 0; max-width: 780px;">
                      Designed for participants in prison transition, parolees, and halfway houses that do not permit residents to independently control earned wages. Clean Pathways provides authorized custodial fund administration, automated restitution payouts, and second-chance card options.
                    </p>
                  </div>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <button type="button" class="btn btn-sm btn-outline-blue" id="btnInitiateAchModal">
                      ⚡ Transfer / P2P ACH Payout
                    </button>
                    <button type="button" class="btn btn-sm btn-accent" id="btnExportCustodialLedger">
                      📋 Custodial Audit Statement
                    </button>
                  </div>
                </div>

                <!-- 3-Column Feature Cards: Direct Deposit | Chime Banking | Custodial Escrow -->
                <div class="grid-3" style="gap: 18px; margin-bottom: 24px;">
                  
                  <!-- Card 1: Direct Deposit Allocation -->
                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                      <span style="font-weight: 700; font-size: 0.92rem; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                        <span>📥</span> Employer Direct Deposit
                      </span>
                      <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Active Route</span>
                    </div>
                    <p style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 12px;">
                      Employer routes payroll to Clean Pathways FBO participant custodial trust account.
                    </p>
                    <div style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: var(--radius-sm); padding: 10px 12px; font-size: 0.78rem; margin-bottom: 12px;">
                      <div><strong>Bank:</strong> First Utah Bank (FBO Clean Pathways)</div>
                      <div><strong>Routing #:</strong> <code style="color: #1e40af;">124002971</code></div>
                      <div><strong>Custodial Acct:</strong> <code style="color: #1e40af;">8492-0199-JOHN-D</code></div>
                      <div><strong>Payroll Employer:</strong> Wasatch Logistics Hub</div>
                    </div>
                    <div style="font-size: 0.78rem; color: #166534; font-weight: 600;">
                      ✓ Automated Split Allocation:
                    </div>
                    <ul style="font-size: 0.75rem; color: var(--text-muted); margin: 4px 0 0 16px;">
                      <li>50% Program Living & Room/Board Fee ($450)</li>
                      <li>20% Court Restitution & Legal Fines ($180)</li>
                      <li>15% Supervised Exit Savings Reserve ($135)</li>
                      <li>15% Personal Allowance to Chime Card ($135)</li>
                    </ul>
                  </div>

                  <!-- Card 2: Second-Chance Chime Banking -->
                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                      <span style="font-weight: 700; font-size: 0.92rem; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                        <span>💳</span> Chime Second-Chance Card
                      </span>
                      <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Chime Linked</span>
                    </div>
                    <p style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 12px;">
                      For participants who cannot open local bank accounts due to past credit/ChexSystems flags.
                    </p>
                    <div style="background: linear-gradient(135deg, #141e82 0%, #1e3a8a 100%); color: #ffffff; border-radius: var(--radius-md); padding: 14px 16px; margin-bottom: 12px; box-shadow: var(--shadow-sm);">
                      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span style="font-weight: 800; font-size: 0.85rem; letter-spacing: 1px; color: #82D200;">chime</span>
                        <span style="font-size: 0.72rem; color: #cbd5e1;">Visa Debit</span>
                      </div>
                      <div style="font-family: monospace; font-size: 0.95rem; letter-spacing: 2px; margin-bottom: 8px;">
                        •••• •••• •••• 4892
                      </div>
                      <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                        <div>
                          <div style="font-size: 0.65rem; color: #94a3b8; text-transform: uppercase;">Cardholder</div>
                          <div style="font-size: 0.78rem; font-weight: 700;">JOHN DAVID</div>
                        </div>
                        <div style="text-align: right;">
                          <div style="font-size: 0.65rem; color: #94a3b8; text-transform: uppercase;">Available Allowance</div>
                          <div style="font-size: 0.92rem; font-weight: 700; color: #82D200;">$245.00</div>
                        </div>
                      </div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.75rem;">
                      <span style="color: var(--text-muted);">Spend Limits Monitored</span>
                      <button type="button" class="btn btn-sm btn-outline-blue" style="padding: 2px 8px; font-size: 0.72rem;" onclick="window.notify?.info('Chime Partner Portal: Replacement card / PIN settings managed with Case Manager.');">
                        Manage Card
                      </button>
                    </div>
                  </div>

                  <!-- Card 3: Custodial Escrow & Safeguards -->
                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                      <span style="font-weight: 700; font-size: 0.92rem; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                        <span>🛡️</span> Custodial Safeguards Ledger
                      </span>
                      <span class="status-badge-live badge-alert-soft" style="font-size: 0.72rem; background: #e0f2fe; color: #0369a1;">Audited Escrow</span>
                    </div>
                    <p style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 10px;">
                      Authorized back-end escrow balance held under Case Manager & Director dual-signoff.
                    </p>
                    <div style="border-top: 1px solid var(--border-color); padding: 8px 0; font-size: 0.8125rem;">
                      <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                        <span style="color: var(--text-muted);">Cumulative Earned (YTD):</span>
                        <strong>$4,400.00</strong>
                      </div>
                      <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                        <span style="color: var(--text-muted);">Program Fees Paid:</span>
                        <strong style="color: #dc2626;">-$900.00</strong>
                      </div>
                      <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                        <span style="color: var(--text-muted);">Court Restitution Paid:</span>
                        <strong style="color: #dc2626;">-$450.00</strong>
                      </div>
                      <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                        <span style="color: var(--text-muted);">Allowances Disbursed:</span>
                        <strong style="color: #dc2626;">-$490.00</strong>
                      </div>
                      <div style="display: flex; justify-content: space-between; margin-top: 8px; border-top: 1px dashed var(--border-color); padding-top: 6px;">
                        <strong style="color: var(--color-primary);">Escrow Reserve Balance:</strong>
                        <strong style="color: #16a34a; font-size: 1rem;">$2,560.00</strong>
                      </div>
                    </div>
                    <div style="background: #f0fdf4; border-radius: var(--radius-sm); padding: 6px 10px; font-size: 0.72rem; color: #166534; margin-top: 8px;">
                      🔒 FDIC-Insured Escrow • Re-entry release payout upon graduation.
                    </div>
                  </div>

                </div>

                <!-- Recent P2P ACH & Restitution Transactions Table -->
                <div>
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h5 style="margin: 0; font-size: 0.95rem; color: var(--color-primary);">
                      📋 Recent P2P ACH Transfers & Automated Allocations
                    </h5>
                    <span style="font-size: 0.75rem; color: var(--text-muted);">Subject to banking verification & judicial receipts</span>
                  </div>

                  <div style="overflow-x: auto; border: 1px solid var(--border-color); border-radius: var(--radius-md);">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.8125rem;">
                      <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid var(--border-color); text-align: left;">
                          <th style="padding: 10px 14px;">Date</th>
                          <th style="padding: 10px 14px;">Transfer Type & Counterparty</th>
                          <th style="padding: 10px 14px;">Method / Rail</th>
                          <th style="padding: 10px 14px;">Status & Verification</th>
                          <th style="padding: 10px 14px; text-align: right;">Amount (USD)</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                          <td style="padding: 10px 14px; color: var(--text-muted);">Nov 01, 2026</td>
                          <td style="padding: 10px 14px; font-weight: 600;">Employer Direct Deposit — Wasatch Logistics Hub</td>
                          <td style="padding: 10px 14px;"><span class="tag-perm" style="background: #dbeafe; color: #1e40af;">Direct Deposit ACH</span></td>
                          <td style="padding: 10px 14px;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Cleared & Split</span></td>
                          <td style="padding: 10px 14px; text-align: right; color: #16a34a; font-weight: 700;">+$1,100.00</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                          <td style="padding: 10px 14px; color: var(--text-muted);">Nov 02, 2026</td>
                          <td style="padding: 10px 14px; font-weight: 600;">Davis County 2nd District Court — Criminal Restitution Payout</td>
                          <td style="padding: 10px 14px;"><span class="tag-perm" style="background: #fee2e2; color: #991b1b;">Judicial ACH Wire</span></td>
                          <td style="padding: 10px 14px;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Receipt #CR-88219</span></td>
                          <td style="padding: 10px 14px; text-align: right; color: #dc2626; font-weight: 700;">-$150.00</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                          <td style="padding: 10px 14px; color: var(--text-muted);">Nov 02, 2026</td>
                          <td style="padding: 10px 14px; font-weight: 600;">Chime Debit Card — Bi-Weekly Living Allowance Transfer</td>
                          <td style="padding: 10px 14px;"><span class="tag-perm" style="background: #dcfce7; color: #166534;">P2P Instant ACH</span></td>
                          <td style="padding: 10px 14px;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Loaded to Card ****4892</span></td>
                          <td style="padding: 10px 14px; text-align: right; color: #dc2626; font-weight: 700;">-$125.00</td>
                        </tr>
                        <tr>
                          <td style="padding: 10px 14px; color: var(--text-muted);">Nov 02, 2026</td>
                          <td style="padding: 10px 14px; font-weight: 600;">Clean Pathways Program Residency & Discipleship Housing Fee</td>
                          <td style="padding: 10px 14px;"><span class="tag-perm">Internal Escrow Split</span></td>
                          <td style="padding: 10px 14px;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Verified by Director</span></td>
                          <td style="padding: 10px 14px; text-align: right; color: #dc2626; font-weight: 700;">-$450.00</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                <!-- SECTION 4: Organizational & Financial Administration Hub (Executive Director 16 Nov Update) -->
                <div style="margin-top: 36px; border-top: 2px dashed #cbd5e1; padding-top: 28px;">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
                    <div>
                      <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 6px;">
                        <span style="background: #e0e7ff; color: #4338ca; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                          ORGANIZATIONAL & FINANCIAL ADMINISTRATION
                        </span>
                        <span style="background: #f1f5f9; color: #334155; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                          FOUNDATION ARCHITECTURE
                        </span>
                      </div>
                      <h4 style="font-size: 1.3rem; color: var(--color-primary); margin: 0 0 4px;">
                        🏢 Clean Pathways Enterprise Financial & Administration Console
                      </h4>
                      <p style="font-size: 0.84rem; color: var(--text-muted); margin: 0; max-width: 780px;">
                        Supporting broader organizational governance: U.S. Bank corporate accounts, payees & vendors, restricted escrow funds, employee administration, donor & grant records, and board financial oversight.
                      </p>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                      <button type="button" class="btn btn-sm btn-outline-blue" id="btnOpenNewVendorModal">
                        ➕ Add Payee / Vendor
                      </button>
                      <button type="button" class="btn btn-sm btn-accent" id="btnOpenPurchaseProposalModal">
                        📝 Submit Purchase Proposal
                      </button>
                    </div>
                  </div>

                  <!-- 1. U.S. Bank Corporate Accounts Overview -->
                  <div style="margin-bottom: 24px;">
                    <h5 style="margin: 0 0 10px; font-size: 0.95rem; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                      <span>🏛️</span> U.S. Bank Institutional Accounts & Treasury
                    </h5>
                    <div class="grid-3" style="gap: 14px;">
                      
                      <!-- Account 1 -->
                      <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px; box-shadow: var(--shadow-sm);">
                        <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">U.S. Bank • Operating Checking</div>
                        <div style="font-size: 1.4rem; font-weight: 800; color: var(--color-primary); margin: 4px 0 2px;">$68,450.00</div>
                        <div style="font-size: 0.75rem; color: #166534; font-weight: 600;">✓ Active • Routing: 124002971 (Acct #••••4190)</div>
                        <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 6px;">Facility operations, utility debits & general program costs.</div>
                      </div>

                      <!-- Account 2 -->
                      <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px; box-shadow: var(--shadow-sm);">
                        <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">U.S. Bank • Custodial Escrow Reserve</div>
                        <div style="font-size: 1.4rem; font-weight: 800; color: #4338ca; margin: 4px 0 2px;">$14,280.00</div>
                        <div style="font-size: 0.75rem; color: #4338ca; font-weight: 600;">🔒 Audited Escrow (Acct #••••8492)</div>
                        <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 6px;">Restricted resident earned wages & judicial restitution funds.</div>
                      </div>

                      <!-- Account 3 -->
                      <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px; box-shadow: var(--shadow-sm);">
                        <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">U.S. Bank • Payroll & Tax Reserve</div>
                        <div style="font-size: 1.4rem; font-weight: 800; color: #0284c7; margin: 4px 0 2px;">$22,800.00</div>
                        <div style="font-size: 0.75rem; color: #0369a1; font-weight: 600;">✓ Bi-Weekly Auto-Disbursement (Acct #••••9912)</div>
                        <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 6px;">Staff salaries, FICA/withholding & payroll clearing.</div>
                      </div>

                    </div>
                  </div>

                  <!-- 2. Payees & Vendors Directory Table -->
                  <div style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                      <h5 style="margin: 0; font-size: 0.95rem; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                        <span>📜</span> Authorized Payees & Commercial Vendors Directory
                      </h5>
                      <span style="font-size: 0.75rem; color: var(--text-muted);">5 Verified Payees Active</span>
                    </div>

                    <div style="overflow-x: auto; border: 1px solid var(--border-color); border-radius: var(--radius-md);">
                      <table style="width: 100%; border-collapse: collapse; font-size: 0.8125rem;">
                        <thead>
                          <tr style="background: #f8fafc; border-bottom: 1px solid var(--border-color); text-align: left;">
                            <th style="padding: 10px 14px;">Vendor / Payee Name</th>
                            <th style="padding: 10px 14px;">Category</th>
                            <th style="padding: 10px 14px;">Terms / Auto-Pay</th>
                            <th style="padding: 10px 14px;">Monthly Commitment</th>
                            <th style="padding: 10px 14px; text-align: right;">Status</th>
                          </tr>
                        </thead>
                        <tbody id="vendorDirectoryTbody">
                          <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 10px 14px; font-weight: 600; color: var(--color-primary);">Wasatch Property Group LLC</td>
                            <td style="padding: 10px 14px;">Facility Lease (Kaysville Residence)</td>
                            <td style="padding: 10px 14px;"><span class="tag-perm" style="background: #dcfce7; color: #166534;">ACH Auto-Debit (1st of Month)</span></td>
                            <td style="padding: 10px 14px; font-weight: 600;">$3,200.00 / mo</td>
                            <td style="padding: 10px 14px; text-align: right;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Current</span></td>
                          </tr>
                          <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 10px 14px; font-weight: 600; color: var(--color-primary);">Rocky Mountain Power & Enbridge Gas</td>
                            <td style="padding: 10px 14px;">Residence Utilities (Electric & Gas)</td>
                            <td style="padding: 10px 14px;"><span class="tag-perm" style="background: #dcfce7; color: #166534;">EFT Direct Debit</span></td>
                            <td style="padding: 10px 14px; font-weight: 600;">~$480.00 / mo</td>
                            <td style="padding: 10px 14px; text-align: right;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Current</span></td>
                          </tr>
                          <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 10px 14px; font-weight: 600; color: var(--color-primary);">Davis County Toxicology Diagnostics Lab</td>
                            <td style="padding: 10px 14px;">Urinalysis (UA) Drug Screen Testing</td>
                            <td style="padding: 10px 14px;"><span class="tag-perm">Net 30 Invoicing</span></td>
                            <td style="padding: 10px 14px; font-weight: 600;">$650.00 / mo</td>
                            <td style="padding: 10px 14px; text-align: right;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Current</span></td>
                          </tr>
                          <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 10px 14px; font-weight: 600; color: var(--color-primary);">Utah Food Bank Partnership</td>
                            <td style="padding: 10px 14px;">Pantry Nutrition & Food Program</td>
                            <td style="padding: 10px 14px;"><span class="tag-perm">Monthly Partnership Grant</span></td>
                            <td style="padding: 10px 14px; font-weight: 600;">$820.00 / mo</td>
                            <td style="padding: 10px 14px; text-align: right;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Current</span></td>
                          </tr>
                          <tr>
                            <td style="padding: 10px 14px; font-weight: 600; color: var(--color-primary);">Davis Behavioral Health Medical Group</td>
                            <td style="padding: 10px 14px;">Clinical Psychiatric Consultation</td>
                            <td style="padding: 10px 14px;"><span class="tag-perm">Third-Party Medicaid / Non-Profit</span></td>
                            <td style="padding: 10px 14px; font-weight: 600;">$350.00 / mo</td>
                            <td style="padding: 10px 14px; text-align: right;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Current</span></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <!-- 3. Escrow, Restricted Funds, Employee Administration & Donors Grid -->
                  <div class="grid-2" style="gap: 20px; margin-bottom: 24px;">
                    
                    <!-- Escrow & Restricted Funds Card -->
                    <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                      <h5 style="margin: 0 0 10px; font-size: 0.95rem; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                        <span>🔒</span> Escrow & Restricted Funds Accounting
                      </h5>
                      <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 12px;">
                        Fiduciary isolation of donor-designated and state-restricted grant awards:
                      </div>

                      <div style="border-top: 1px solid var(--border-color); padding: 8px 0; font-size: 0.8125rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                          <span style="font-weight: 600;">State of Utah Community Recovery Grant:</span>
                          <strong style="color: #166534;">$16,400.00 (Restricted)</strong>
                        </div>
                        <div style="font-size: 0.72rem; color: var(--text-muted); margin-bottom: 8px;">Restricted strictly to bed subsidy & drug screen toxicology panels.</div>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                          <span style="font-weight: 600;">Private Donor Chapel Renovation Endowment:</span>
                          <strong style="color: #4338ca;">$8,500.00 (Restricted)</strong>
                        </div>
                        <div style="font-size: 0.72rem; color: var(--text-muted); margin-bottom: 8px;">Restricted to library and prayer room furnishings.</div>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                          <span style="font-weight: 600;">Resident Post-Release Custodial Escrow:</span>
                          <strong style="color: #0284c7;">$14,280.00 (Escrow)</strong>
                        </div>
                        <div style="font-size: 0.72rem; color: var(--text-muted);">Held in trust for 8 enrolled residents for graduation housing deposits.</div>
                      </div>
                    </div>

                    <!-- Employee & Staff Administration Card -->
                    <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                      <h5 style="margin: 0 0 10px; font-size: 0.95rem; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                        <span>👥</span> Employee & Staff Administration
                      </h5>
                      <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 12px;">
                        Payroll verification and staff credentials oversight:
                      </div>

                      <div style="border-top: 1px solid var(--border-color); padding: 6px 0; font-size: 0.8125rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                          <div>
                            <strong style="color: var(--color-primary);">Executive Director</strong>
                            <div style="font-size: 0.72rem; color: var(--text-muted);">Executive Director • Full Administration</div>
                          </div>
                          <span class="status-badge-live badge-compliant" style="font-size: 0.7rem;">W-2 • Direct Deposit Active</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                          <div>
                            <strong style="color: var(--color-primary);">Sarah Jenkins, LCSW</strong>
                            <div style="font-size: 0.72rem; color: var(--text-muted);">Clinical Case Manager • Davis County Liaison</div>
                          </div>
                          <span class="status-badge-live badge-compliant" style="font-size: 0.7rem;">W-2 • Direct Deposit Active</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                          <div>
                            <strong style="color: var(--color-primary);">David Reynolds</strong>
                            <div style="font-size: 0.72rem; color: var(--text-muted);">Volunteer & Discipleship Coordinator</div>
                          </div>
                          <span class="status-badge-live badge-compliant" style="font-size: 0.7rem;">Stipend • Direct Deposit Active</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center;">
                          <div>
                            <strong style="color: var(--color-primary);">Mark Olsen</strong>
                            <div style="font-size: 0.72rem; color: var(--text-muted);">Residence House Supervisor (Shift Lead)</div>
                          </div>
                          <span class="status-badge-live badge-compliant" style="font-size: 0.7rem;">Hourly • Direct Deposit Active</span>
                        </div>
                      </div>
                    </div>

                  </div>

                  <!-- 4. Donors, Grantors & Purchase Proposals Section -->
                  <div class="grid-2" style="gap: 20px;">
                    
                    <!-- Donors & Grantors Overview -->
                    <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                      <h5 style="margin: 0 0 10px; font-size: 0.95rem; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                        <span>🎁</span> Donors & Institutional Grantors
                      </h5>
                      <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 10px;">
                        Major institutional supporters and 501(c)(3) gift receipts:
                      </div>

                      <div style="border-top: 1px solid var(--border-color); padding: 8px 0; font-size: 0.8125rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                          <strong>State of Utah DSAMH Grant #UT-8812</strong>
                          <span class="status-badge-live badge-compliant" style="font-size: 0.7rem;">$35,000 / Annual Award</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                          <strong>Eccles Foundation Non-Profit Award</strong>
                          <span class="status-badge-live badge-compliant" style="font-size: 0.7rem;">$15,000 / Disbursed</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                          <strong>Kaysville Bible Church Monthly Gift</strong>
                          <span class="status-badge-live badge-compliant" style="font-size: 0.7rem;">$1,000 / Monthly Partner</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                          <strong>Private Discipleship Donors (Circle of 24)</strong>
                          <span class="status-badge-live badge-compliant" style="font-size: 0.7rem;">$3,450 / Monthly Recurring</span>
                        </div>
                      </div>
                    </div>

                    <!-- Purchase Proposals & Expenditure Requests Workflow -->
                    <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <h5 style="margin: 0; font-size: 0.95rem; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                          <span>📝</span> Active Purchase Proposals
                        </h5>
                        <span style="font-size: 0.75rem; color: #b45309; font-weight: 700; background: #fef3c7; padding: 2px 8px; border-radius: 4px;">1 Pending Board Review</span>
                      </div>

                      <div style="border-top: 1px solid var(--border-color); padding: 8px 0; font-size: 0.8125rem;" id="purchaseProposalsContainer">
                        
                        <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: var(--radius-sm); padding: 10px 12px; margin-bottom: 10px;">
                          <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                              <strong style="color: #92400e;">Passenger Van Transmission Service & Snow Tires</strong>
                              <div style="font-size: 0.72rem; color: var(--text-muted);">Submitted by: Mark Olsen (House Supervisor) • Quote: Les Schwab Layton</div>
                            </div>
                            <strong style="color: #b45309; font-size: 0.95rem;">$2,450.00</strong>
                          </div>
                          <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                            <span style="font-size: 0.72rem; color: #78350f;">Status: Forwarded to Board for Dec 03 Meeting</span>
                            <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.72rem; padding: 2px 8px;" onclick="window.notify?.info('Viewing quote attachment: Les_Schwab_Van_Estimate_8492.pdf');">View Quote PDF</button>
                          </div>
                        </div>

                        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-sm); padding: 10px 12px;">
                          <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                              <strong style="color: #166534;">Commercial Heavy-Duty Washer/Dryer Pair</strong>
                              <div style="font-size: 0.72rem; color: var(--text-muted);">Submitted by: Sarah Jenkins • Home Depot Pro Kaysville</div>
                            </div>
                            <strong style="color: #166534; font-size: 0.95rem;">$3,800.00</strong>
                          </div>
                          <div style="font-size: 0.72rem; color: #166534; margin-top: 6px;">
                            ✓ Approved by Board Resolution 2026-07 • Delivered & Installed
                          </div>
                        </div>

                      </div>
                    </div>

                  </div>
                </div>

              </div>
            </div>

            <!-- TAB 4: Journaling & Harm Indicators (Requirement 6, Document 1) -->
            <div class="portal-tab-section" id="tabJournal" style="display: none;">
              <h3 style="margin-bottom: 4px;">Daily Spiritual Journal & Reflection</h3>
              <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 20px;">
                Entering reflections triggers 3–5 minutes of meditation and prayer. Entries remain private unless self-harm indicators trigger an urgent notification to the Director.
              </p>

              <!-- Mode Selection (Free Mode vs Directed Mode) -->
              <div style="display: flex; gap: 20px; margin-bottom: 16px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 600;">
                  <input type="radio" name="journalMode" value="free" checked> Free Mode (Open Journaling)
                </label>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 600;">
                  <input type="radio" name="journalMode" value="directed"> Directed Mode (Scripture Prompt)
                </label>
              </div>

              <!-- Directed Prompt Box -->
              <div id="directedPromptBox" style="display: none; background: var(--color-accent-subtle); border-left: 4px solid var(--color-accent); padding: 16px; border-radius: var(--radius-sm); margin-bottom: 16px;">
                <strong>Today's Directed Prompt (James 1:2-4):</strong><br>
                <em>"Consider it pure joy, my brothers, whenever you face trials of many kinds..."</em><br>
                What trial did you face today, and how did leaning on God's strength help you endure it without giving in?
              </div>

              <!-- Journal Textarea with simulated Harm Indicator Detection -->
              <div class="form-group">
                <textarea id="journalTextarea" class="form-control" style="min-height: 180px;" placeholder="Write your reflection here... (Try typing words like 'hopeless' to see how the safety indicator protects the student)"></textarea>
              </div>

              <div id="harmFlagWarning" style="display: none; align-items: center; gap: 8px; background: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 10px 14px; border-radius: var(--radius-sm); font-size: 0.8125rem; font-weight: 600; margin-bottom: 16px;">
                ⚠️ Safety Notice: Emotional distress keyword flagged. Private supportive alert queued for Director Executive Director & your assigned Mentor.
              </div>

              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px;">
                <button class="btn btn-blue" onclick="window.notify?.info('Reflection saved and prayer timer logged (3:00 min)!')">Save Reflection & Log Prayer</button>
                <span style="font-size: 0.8125rem; color: var(--text-muted);">Encrypted with HIPAA-compliant safeguards</span>
              </div>

              <!-- Director Harm Indicator Query / Configuration Module (Document 1) -->
              <div class="card director-only" id="directorHarmKeywordsSection" style="display: none; border-left: 4px solid #ef4444; background: #fff5f5; padding: 22px;">
                <h4 style="color: #b91c1c; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                  <span>🛡️</span> Director Harm Indicator Keyword Manager (Executive Director)
                </h4>
                <p style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 14px;">
                  Configure monitored terms that trigger supportive director alerts when typed in student daily reflections.
                </p>
                <div id="harmKeywordsBadgeList" style="margin-bottom: 14px;"></div>
                <div style="display: flex; gap: 8px; max-width: 450px;">
                  <input type="text" id="newHarmKeywordInput" class="form-control" placeholder="Add new indicator term (e.g., overwhelmed)" style="font-size: 0.875rem;">
                  <button type="button" class="btn btn-sm btn-blue" id="btnAddHarmKeyword">+ Add Term</button>
                </div>
              </div>

              <!-- Course Journal Summaries & Privacy-Preserving Facilitator Digest (Executive Director Update) -->
              <div class="card" style="margin-top: 28px; border: 1.5px solid #cbd5e1; background: #ffffff; padding: 26px; box-shadow: var(--shadow-sm);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; margin-bottom: 18px;">
                  <div>
                    <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 6px;">
                      <span style="background: #e0e7ff; color: #4338ca; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                        FACILITATOR SUMMARY DIGEST
                      </span>
                      <span style="background: #dcfce7; color: #166534; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                        PRIVACY-PRESERVING & CONSENT-BASED
                      </span>
                    </div>
                    <h4 style="font-size: 1.25rem; color: var(--color-primary); margin: 0 0 4px;">
                      📑 Coursework Journal & Uploaded PDF Summaries
                    </h4>
                    <p style="font-size: 0.84rem; color: var(--text-muted); margin: 0; max-width: 760px;">
                      Generates individual, condensed summaries of participant reflections and uploaded PDFs within a course. Facilitators receive an actionable discipleship overview without exposing or reading the participant's full private journal entries.
                    </p>
                  </div>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                    <button type="button" class="btn btn-sm btn-accent" id="btnRunDigestSummarizer">
                      ⚡ Run Automated Class Digest
                    </button>
                  </div>
                </div>

                <!-- Course Selector Toolbar -->
                <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px 18px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                  <div style="display: flex; align-items: center; gap: 10px; flex: 1; min-width: 280px;">
                    <label for="digestCourseSelect" style="font-size: 0.85rem; font-weight: 700; color: var(--color-primary); white-space: nowrap;">
                      Active Course Class:
                    </label>
                    <select id="digestCourseSelect" class="form-control" style="font-weight: 600; font-size: 0.875rem;">
                      <option value="study1">Study 1: How Can I Know if I am a Christian? (10 Enrolled)</option>
                      <option value="study2">Study 2: A Quick Look at the Bible (8 Enrolled)</option>
                      <option value="study3">Study 3: Attitudes (6 Enrolled)</option>
                      <option value="study4">Study 4: Temptation (7 Enrolled)</option>
                      <option value="lifeskills">Life Skills: Emotional Regulation & Restitution (9 Enrolled)</option>
                    </select>
                  </div>
                  <div style="font-size: 0.78rem; color: var(--text-muted);" id="digestTimestampDisplay">
                    🔄 Digest Status: <strong>Synced Today @ 2:45 PM</strong> (3 Summaries Ready)
                  </div>
                </div>

                <!-- Privacy & Participant Consent Callout -->
                <div style="background: #eff6ff; border-left: 4px solid #3b82f6; border-radius: var(--radius-sm); padding: 12px 16px; margin-bottom: 22px; font-size: 0.8125rem; color: #1e40af; display: flex; align-items: flex-start; gap: 10px;">
                  <span style="font-size: 1.2rem;">🔒</span>
                  <div>
                    <strong>Executive Director Privacy Safeguard Protocol:</strong> Full resident journal text is never disclosed to group facilitators. The system creates an automated individual digest from text and uploaded PDFs, securely routed only to authorized facilitators with active participant consent.
                  </div>
                </div>

                <!-- Summaries Container Grid -->
                <div style="display: flex; flex-direction: column; gap: 16px;" id="digestCardsContainer">
                  
                  <!-- Resident Summary 1: John David -->
                  <div class="card" style="background: #ffffff; border: 1px solid var(--border-color); padding: 18px; box-shadow: var(--shadow-sm);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                      <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                          <h5 style="margin: 0; font-size: 1.05rem; color: var(--color-primary);">John David</h5>
                          <span style="background: #dcfce7; color: #166534; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 4px;">Phase 2 Resident</span>
                          <span style="background: #f1f5f9; color: #475569; font-size: 0.72rem; font-weight: 600; padding: 2px 8px; border-radius: 4px;">Resident #084</span>
                        </div>
                        <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 3px;">
                          Course: <em>How Can I Know if I am a Christian?</em> • Lessons Completed: <strong>4 of 10</strong>
                        </div>
                      </div>
                      <div style="text-align: right;">
                        <span style="font-size: 0.75rem; color: #16a34a; font-weight: 700; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 3px 8px; border-radius: 4px;">
                          ✓ Participant Consent Verified
                        </span>
                      </div>
                    </div>

                    <div style="background: #f8fafc; border-radius: var(--radius-sm); padding: 12px 14px; margin-bottom: 12px; font-size: 0.84rem; line-height: 1.5;">
                      <div style="font-weight: 700; color: var(--color-primary); margin-bottom: 4px; font-size: 0.8125rem;">
                        Automated Thematic Digest (Synthesized from 4 Daily Reflections & 1 Uploaded PDF: <code>Personal_Testimony_Draft.pdf</code>):
                      </div>
                      <ul style="margin: 0 0 0 18px; color: var(--text-body);">
                        <li><strong>Spiritual Growth:</strong> Strong engagement with Mind & Will commitment; actively memorizing Romans 8:16.</li>
                        <li><strong>Doubts & Questions:</strong> Asked thoughtful reflection questions regarding how to overcome past guilt and doubt when old memories surface.</li>
                        <li><strong>Workplace & Routine:</strong> Reports feeling well-grounded at Wasatch Logistics job; curfew schedule adhered to with zero late flags.</li>
                      </ul>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.78rem; flex-wrap: wrap; gap: 8px;">
                      <div style="color: #4338ca;">
                        <strong>Facilitator Recommendation:</strong> Affirm John's progress during Wednesday study. Review Chapter 4 doubt-conquering exercises.
                      </div>
                      <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.75rem; padding: 3px 10px;" onclick="window.notify?.info('Facilitator note logged for John David.');">
                        📝 Add Facilitator Note
                      </button>
                    </div>
                  </div>

                  <!-- Resident Summary 2: Marcus Vance -->
                  <div class="card" style="background: #ffffff; border: 1px solid var(--border-color); padding: 18px; box-shadow: var(--shadow-sm);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                      <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                          <h5 style="margin: 0; font-size: 1.05rem; color: var(--color-primary);">Marcus Vance</h5>
                          <span style="background: #fee2e2; color: #991b1b; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 4px;">Phase 1 Intake</span>
                          <span style="background: #f1f5f9; color: #475569; font-size: 0.72rem; font-weight: 600; padding: 2px 8px; border-radius: 4px;">Resident #092</span>
                        </div>
                        <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 3px;">
                          Course: <em>How Can I Know if I am a Christian?</em> • Lessons Completed: <strong>2 of 10</strong>
                        </div>
                      </div>
                      <div style="text-align: right;">
                        <span style="font-size: 0.75rem; color: #16a34a; font-weight: 700; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 3px 8px; border-radius: 4px;">
                          ✓ Participant Consent Verified
                        </span>
                      </div>
                    </div>

                    <div style="background: #f8fafc; border-radius: var(--radius-sm); padding: 12px 14px; margin-bottom: 12px; font-size: 0.84rem; line-height: 1.5;">
                      <div style="font-weight: 700; color: var(--color-primary); margin-bottom: 4px; font-size: 0.8125rem;">
                        Automated Thematic Digest (Synthesized from 3 Daily Reflections & 1 Uploaded PDF: <code>Spiritual_Intake_Goals.pdf</code>):
                      </div>
                      <ul style="margin: 0 0 0 18px; color: var(--text-body);">
                        <li><strong>Intake Reintegration:</strong> Adjusting positively to residence routine; expressed appreciation for quiet evening devotions.</li>
                        <li><strong>Emotional Regulation:</strong> Reflections indicate occasional feelings of being overwhelmed by schedule changes; responded well to Psalm 23 prompt.</li>
                        <li><strong>Coursework Pace:</strong> Completed Lessons 1 and 2 guidebooks on time; working on Quiz 1 study guide.</li>
                      </ul>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.78rem; flex-wrap: wrap; gap: 8px;">
                      <div style="color: #4338ca;">
                        <strong>Facilitator Recommendation:</strong> Pair with senior mentor David Reynolds for 15-minute weekly scripture check-in.
                      </div>
                      <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.75rem; padding: 3px 10px;" onclick="window.notify?.info('Facilitator note logged for Marcus Vance.');">
                        📝 Add Facilitator Note
                      </button>
                    </div>
                  </div>

                  <!-- Resident Summary 3: Jason Ward -->
                  <div class="card" style="background: #ffffff; border: 1px solid var(--border-color); padding: 18px; box-shadow: var(--shadow-sm);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                      <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                          <h5 style="margin: 0; font-size: 1.05rem; color: var(--color-primary);">Jason Ward</h5>
                          <span style="background: #fee2e2; color: #991b1b; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 4px;">Phase 1 Intake</span>
                          <span style="background: #f1f5f9; color: #475569; font-size: 0.72rem; font-weight: 600; padding: 2px 8px; border-radius: 4px;">Resident #095</span>
                        </div>
                        <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 3px;">
                          Course: <em>How Can I Know if I am a Christian?</em> • Lessons Completed: <strong>1 of 10</strong>
                        </div>
                      </div>
                      <div style="text-align: right;">
                        <span style="font-size: 0.75rem; color: #16a34a; font-weight: 700; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 3px 8px; border-radius: 4px;">
                          ✓ Participant Consent Verified
                        </span>
                      </div>
                    </div>

                    <div style="background: #f8fafc; border-radius: var(--radius-sm); padding: 12px 14px; margin-bottom: 12px; font-size: 0.84rem; line-height: 1.5;">
                      <div style="font-weight: 700; color: var(--color-primary); margin-bottom: 4px; font-size: 0.8125rem;">
                        Automated Thematic Digest (Synthesized from 2 Daily Reflections):
                      </div>
                      <ul style="margin: 0 0 0 18px; color: var(--text-body);">
                        <li><strong>Family Healing:</strong> Reflections highlight deep desire for reconciliation with children; seeking guidance on rebuilding trust.</li>
                        <li><strong>Curriculum Readiness:</strong> Eager to start Chapter 1 commitment exercises; requests extra writing assistance for guidebook.</li>
                      </ul>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.78rem; flex-wrap: wrap; gap: 8px;">
                      <div style="color: #4338ca;">
                        <strong>Facilitator Recommendation:</strong> Introduce to Family Support Network coordinator for authorized visitation planning.
                      </div>
                      <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.75rem; padding: 3px 10px;" onclick="window.notify?.info('Facilitator note logged for Jason Ward.');">
                        📝 Add Facilitator Note
                      </button>
                    </div>
                  </div>

                </div>

              </div>
            </div>

            <!-- TAB: Family & Support Network (Executive Director Update) -->
            <div class="portal-tab-section" id="tabFamilySupport" style="display: none;">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
                <div>
                  <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 4px;">
                    <span style="background: #e0e7ff; color: #4338ca; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                      PARTICIPANT RELATIONSHIP RECORDS
                    </span>
                    <span style="background: #dcfce7; color: #166534; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                      FAMILY RESTORATION & ACCOUNTABILITY
                    </span>
                  </div>
                  <h3 style="margin: 0; color: var(--color-primary);">Family & Support Network Directory</h3>
                  <p style="font-size: 0.875rem; color: var(--text-muted); margin: 3px 0 0;">
                    Organize family members, sponsors, mentors, and supportive appointments for resident <strong>John David (Phase 2)</strong>.
                  </p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <button type="button" class="btn btn-sm btn-accent" id="btnOpenAddSupportModal">
                    ➕ Add Support Contact
                  </button>
                </div>
              </div>

              <!-- Quick Status Bar -->
              <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 24px;">
                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px 18px; box-shadow: var(--shadow-sm);">
                  <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Authorized Support Network</div>
                  <div style="font-size: 1.4rem; font-weight: 800; color: var(--color-primary); margin-top: 2px;" id="countFamilyMembers">4 Contacts</div>
                </div>
                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px 18px; box-shadow: var(--shadow-sm);">
                  <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Upcoming Birthday Alert</div>
                  <div style="font-size: 1.05rem; font-weight: 700; color: #b45309; margin-top: 4px;">🎂 Mary David (Mother) • Mar 14</div>
                </div>
                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px 18px; box-shadow: var(--shadow-sm);">
                  <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Next Scheduled Visit / Call</div>
                  <div style="font-size: 1.05rem; font-weight: 700; color: #166534; margin-top: 4px;">📅 Sun, Nov 15 @ 2:00 PM (In-Person)</div>
                </div>
              </div>

              <!-- Support Network Member Cards Grid -->
              <div class="grid-2" style="gap: 18px; margin-bottom: 28px;" id="familySupportCardsContainer">
                
                <!-- Contact 1: Mary David (Mother) -->
                <div class="card" style="background: #ffffff; border: 1px solid var(--border-color); padding: 20px; box-shadow: var(--shadow-sm);">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div>
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 1.4rem;">👩</span>
                        <div>
                          <h4 style="margin: 0; font-size: 1.15rem; color: var(--color-primary);">Mary David</h4>
                          <span style="font-size: 0.8125rem; color: var(--text-muted);">Mother • Primary Family Support</span>
                        </div>
                      </div>
                    </div>
                    <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">✓ Approved Visitation</span>
                  </div>

                  <div style="background: #f8fafc; border-radius: var(--radius-sm); padding: 10px 14px; margin-bottom: 12px; font-size: 0.8125rem;">
                    <div>🎂 <strong>Birthday:</strong> March 14, 1968 (Age 58)</div>
                    <div>🕒 <strong>Approved Visitation Schedule:</strong> Sundays 1:00 PM – 4:00 PM (Clean Pathways Residence Guest Area)</div>
                    <div>📅 <strong>Next Appointment:</strong> Sunday, Nov 15 @ 2:00 PM (In-Person Family Visit)</div>
                  </div>

                  <div style="font-size: 0.8125rem; color: var(--text-body); margin-bottom: 12px; line-height: 1.45;">
                    <strong>Notes / Support Messages:</strong><br>
                    <span style="color: var(--text-muted);">“Attends Clean Pathways monthly family encouragement night. Extremely supportive of John's sobriety; communicates regularly with Case Manager Sarah.”</span>
                  </div>

                  <div style="border-top: 1px solid var(--border-color); padding-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.75rem; color: var(--text-muted);">Phone: (801) 555-0142</span>
                    <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.75rem; padding: 2px 8px;" onclick="window.notify?.info('Viewing message log with Mary David.');">
                      💬 Log Message / Call
                    </button>
                  </div>
                </div>

                <!-- Contact 2: Robert David (Brother) -->
                <div class="card" style="background: #ffffff; border: 1px solid var(--border-color); padding: 20px; box-shadow: var(--shadow-sm);">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div>
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 1.4rem;">👨</span>
                        <div>
                          <h4 style="margin: 0; font-size: 1.15rem; color: var(--color-primary);">Robert David</h4>
                          <span style="font-size: 0.8125rem; color: var(--text-muted);">Brother • Accountability Partner</span>
                        </div>
                      </div>
                    </div>
                    <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">✓ Approved Transit Pass</span>
                  </div>

                  <div style="background: #f8fafc; border-radius: var(--radius-sm); padding: 10px 14px; margin-bottom: 12px; font-size: 0.8125rem;">
                    <div>🎂 <strong>Birthday:</strong> August 22, 1994 (Age 32)</div>
                    <div>🕒 <strong>Approved Transit Schedule:</strong> Wednesday Evenings (6:00 PM – 8:30 PM for Church Fellowship)</div>
                    <div>📅 <strong>Next Appointment:</strong> Wednesday, Nov 11 @ 6:00 PM (Church Fellowship Ride)</div>
                  </div>

                  <div style="font-size: 0.8125rem; color: var(--text-body); margin-bottom: 12px; line-height: 1.45;">
                    <strong>Notes / Support Messages:</strong><br>
                    <span style="color: var(--text-muted);">“Provides verified transportation to Kaysville Bible Church. Helps keep John accountable to curfews.”</span>
                  </div>

                  <div style="border-top: 1px solid var(--border-color); padding-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.75rem; color: var(--text-muted);">Phone: (801) 555-0188</span>
                    <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.75rem; padding: 2px 8px;" onclick="window.notify?.info('Viewing message log with Robert David.');">
                      💬 Log Message / Call
                    </button>
                  </div>
                </div>

                <!-- Contact 3: David Reynolds (Mentor) -->
                <div class="card" style="background: #ffffff; border: 1px solid var(--border-color); padding: 20px; box-shadow: var(--shadow-sm);">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div>
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 1.4rem;">🤝</span>
                        <div>
                          <h4 style="margin: 0; font-size: 1.15rem; color: var(--color-primary);">David Reynolds</h4>
                          <span style="font-size: 0.8125rem; color: var(--text-muted);">Assigned Clean Pathways Mentor</span>
                        </div>
                      </div>
                    </div>
                    <span class="status-badge-live badge-compliant" style="font-size: 0.72rem; background: #fef3c7; color: #92400e;">Consented Scope</span>
                  </div>

                  <div style="background: #f8fafc; border-radius: var(--radius-sm); padding: 10px 14px; margin-bottom: 12px; font-size: 0.8125rem;">
                    <div>🎂 <strong>Birthday:</strong> October 10, 1980 (Age 46)</div>
                    <div>🕒 <strong>Mentoring Schedule:</strong> Tuesday evenings 6:30 PM – 7:30 PM</div>
                    <div>📅 <strong>Next Appointment:</strong> Tuesday, Nov 10 @ 6:30 PM (Weekly Mentoring Review)</div>
                  </div>

                  <div style="font-size: 0.8125rem; color: var(--text-body); margin-bottom: 12px; line-height: 1.45;">
                    <strong>Notes / Support Messages:</strong><br>
                    <span style="color: var(--text-muted);">“Discipleship mentoring on Teen Challenge Study 1 and resume prep for logistics career progression.”</span>
                  </div>

                  <div style="border-top: 1px solid var(--border-color); padding-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.75rem; color: var(--text-muted);">Email: dreynolds@volunteer.org</span>
                    <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.75rem; padding: 2px 8px;" onclick="window.notify?.info('Viewing message log with David Reynolds.');">
                      💬 Log Message / Call
                    </button>
                  </div>
                </div>

                <!-- Contact 4: Officer Marcus Miller (Court Liaison) -->
                <div class="card" style="background: #ffffff; border: 1px solid var(--border-color); padding: 20px; box-shadow: var(--shadow-sm);">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div>
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 1.4rem;">⚖️</span>
                        <div>
                          <h4 style="margin: 0; font-size: 1.15rem; color: var(--color-primary);">Officer Marcus Miller</h4>
                          <span style="font-size: 0.8125rem; color: var(--text-muted);">Davis County Court Probation Liaison</span>
                        </div>
                      </div>
                    </div>
                    <span class="status-badge-live badge-alert-soft" style="font-size: 0.72rem;">Court Supervision</span>
                  </div>

                  <div style="background: #f8fafc; border-radius: var(--radius-sm); padding: 10px 14px; margin-bottom: 12px; font-size: 0.8125rem;">
                    <div>🎂 <strong>Birthday:</strong> June 05, 1978 (Court Record)</div>
                    <div>🕒 <strong>Check-in Schedule:</strong> 1st & 3rd Thursday of each month @ 10:00 AM</div>
                    <div>📅 <strong>Next Appointment:</strong> Thursday, Nov 19 @ 10:00 AM (Court Progress Check-in)</div>
                  </div>

                  <div style="font-size: 0.8125rem; color: var(--text-body); margin-bottom: 12px; line-height: 1.45;">
                    <strong>Notes / Support Messages:</strong><br>
                    <span style="color: var(--text-muted);">“Reviews UA drug screen lab panel and curfew compliance. Commended John on 60 consecutive days of full sobriety.”</span>
                  </div>

                  <div style="border-top: 1px solid var(--border-color); padding-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.75rem; color: var(--text-muted);">Office: (801) 451-4300</span>
                    <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.75rem; padding: 2px 8px;" onclick="window.notify?.info('Viewing message log with Officer Miller.');">
                      💬 Log Message / Call
                    </button>
                  </div>
                </div>

              </div>

              <!-- Upcoming Schedules & Support Appointments Timeline Table -->
              <div class="card" style="background: #ffffff; border: 1px solid var(--border-color); padding: 22px;">
                <h4 style="font-size: 1.1rem; color: var(--color-primary); margin: 0 0 14px; display: flex; align-items: center; gap: 8px;">
                  <span>📅</span> Upcoming Family & Support Appointments Schedule
                </h4>
                <div style="overflow-x: auto;">
                  <table style="width: 100%; border-collapse: collapse; font-size: 0.84rem;">
                    <thead>
                      <tr style="background: #f8fafc; border-bottom: 1px solid var(--border-color); text-align: left;">
                        <th style="padding: 10px 14px;">Date & Time</th>
                        <th style="padding: 10px 14px;">Support Person</th>
                        <th style="padding: 10px 14px;">Relationship Role</th>
                        <th style="padding: 10px 14px;">Appointment Purpose</th>
                        <th style="padding: 10px 14px;">Authorized Location</th>
                        <th style="padding: 10px 14px; text-align: right;">Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 10px 14px; font-weight: 600;">Tue, Nov 10 • 6:30 PM</td>
                        <td style="padding: 10px 14px;">David Reynolds</td>
                        <td style="padding: 10px 14px;">Mentor</td>
                        <td style="padding: 10px 14px;">Weekly Discipleship & Study 1 Review</td>
                        <td style="padding: 10px 14px;">Kaysville Residence Library</td>
                        <td style="padding: 10px 14px; text-align: right;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Confirmed</span></td>
                      </tr>
                      <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 10px 14px; font-weight: 600;">Wed, Nov 11 • 6:00 PM</td>
                        <td style="padding: 10px 14px;">Robert David</td>
                        <td style="padding: 10px 14px;">Brother</td>
                        <td style="padding: 10px 14px;">Wednesday Church Fellowship Ride</td>
                        <td style="padding: 10px 14px;">Kaysville Bible Church</td>
                        <td style="padding: 10px 14px; text-align: right;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Transit Approved</span></td>
                      </tr>
                      <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 10px 14px; font-weight: 600;">Sun, Nov 15 • 2:00 PM</td>
                        <td style="padding: 10px 14px;">Mary David</td>
                        <td style="padding: 10px 14px;">Mother</td>
                        <td style="padding: 10px 14px;">In-Person Family Visitation</td>
                        <td style="padding: 10px 14px;">Clean Pathways Visiting Room</td>
                        <td style="padding: 10px 14px; text-align: right;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Scheduled</span></td>
                      </tr>
                      <tr>
                        <td style="padding: 10px 14px; font-weight: 600;">Thu, Nov 19 • 10:00 AM</td>
                        <td style="padding: 10px 14px;">Officer Marcus Miller</td>
                        <td style="padding: 10px 14px;">Probation Officer</td>
                        <td style="padding: 10px 14px;">Court Compliance & UA Review</td>
                        <td style="padding: 10px 14px;">Davis County Courthouse (Farmington)</td>
                        <td style="padding: 10px 14px; text-align: right;"><span class="status-badge-live badge-alert-soft" style="font-size: 0.72rem;">Court Date</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

            </div>

            <!-- TAB 5: Secure Messaging (Requirement 5) -->
            <div class="portal-tab-section" id="tabMessages" style="display: none;">
              <h3 style="margin-bottom: 4px;">Role-Based Encrypted Communications</h3>
              <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 20px;">
                Communication channels are restricted according to HIPAA and role permissions:
              </p>

              <div class="card" style="padding: 20px; margin-bottom: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                  <strong>Message from Director Executive Director</strong>
                  <span style="font-size: 0.75rem; color: var(--text-muted);">Today 2:15 PM</span>
                </div>
                <p style="font-size: 0.875rem; color: var(--text-body); margin: 0;">
                  “Great job leading the devotion this morning John. Don't forget your curfew check-in tonight after the service project.”
                </p>
              </div>

              <div class="card" style="padding: 20px; background: #f8fafc;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                  <strong>Case Manager Clinician Notes</strong>
                  <span style="font-size: 0.75rem; color: #b91c1c; font-weight: 700;">RESTRICTED (Director & Case Manager Only)</span>
                </div>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">
                  Confidential clinical progress notes are encrypted and restricted to authorized clinical staff.
                </p>
              </div>
            </div>

            <!-- TAB 6: Community Partner 2-Way Portal (Document 1) -->
            <div class="portal-tab-section" id="tabPartnerPortal" style="display: none;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                <div>
                  <h3 style="margin-bottom: 4px; color: #0369a1;">🏥 Community Partner Secure Portal</h3>
                  <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">
                    Two-way compliance & records exchange with Davis Behavioral Health, Hospitals, and Clinical Providers.
                  </p>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                  <span style="font-size: 0.8125rem; font-weight: 600; color: #0284c7;">Partner Identity:</span>
                  <select id="partnerSelectBox" class="form-control" style="width: auto; font-size: 0.8125rem; padding: 6px 12px;">
                    <option value="dbh">Davis Behavioral Health (Liaison: Sarah Jenkins, LCSW)</option>
                    <option value="mckay">McKay-Dee Hospital (Discharge Coordinator)</option>
                    <option value="counselor">Private Addiction Counselor (Dr. M. Peterson)</option>
                  </select>
                </div>
              </div>

              <div class="grid-2" style="margin-bottom: 24px;">
                <!-- Resident Compliance Summary for Partner -->
                <div class="card" style="border-left: 4px solid #0284c7; padding: 20px;">
                  <h4 style="color: #0369a1; margin-bottom: 12px;">Resident Status Overview: John D.</h4>
                  <div style="font-size: 0.875rem; line-height: 1.8;">
                    <div><strong>Clean Pathways Status:</strong> <span class="status-badge-live badge-compliant">Active Resident (Phase 2)</span></div>
                    <div><strong>Random Drug Screening (UA):</strong> <span style="color: #15803d; font-weight: 600;">Negative / Clean (Sep 20, 2026)</span></div>
                    <div><strong>Program Curfew Compliance:</strong> <span style="color: #15803d; font-weight: 600;">100% On-Time Check-Ins</span></div>
                    <div><strong>Community Service Hours:</strong> 28 Hours Completed</div>
                  </div>
                </div>

                <!-- 2-Way Document Submission for Partner -->
                <div class="card" style="padding: 20px;">
                  <h4 style="color: var(--color-primary); margin-bottom: 8px;">Upload Partner Clinical Document</h4>
                  <p style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 14px;">
                    Upload therapy notes, discharge summaries, or medical evaluations directly to Director Executive Director.
                  </p>
                  <div class="form-group" style="margin-bottom: 12px;">
                    <input type="text" id="partnerDocTitle" class="form-control" placeholder="Document Title (e.g. Monthly Counseling Report)">
                  </div>
                  <button type="button" class="btn btn-sm btn-blue" id="btnPartnerUploadSubmit">
                    📤 Send Document to Clean Pathways
                  </button>
                </div>
              </div>

              <!-- Shared Partner Documents Log -->
              <h4 style="color: var(--color-primary); margin-bottom: 12px;">Two-Way Shared Document Exchange</h4>
              <div class="card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color);">
                <div style="overflow-x: auto;">
                  <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                    <thead>
                      <tr style="background: #f8fafc; border-bottom: 1px solid var(--border-color); text-align: left;">
                        <th style="padding: 12px 16px;">Document</th>
                        <th style="padding: 12px 16px;">Submitted By</th>
                        <th style="padding: 12px 16px;">Date</th>
                        <th style="padding: 12px 16px;">Status</th>
                        <th style="padding: 12px 16px; text-align: right;">Action</th>
                      </tr>
                    </thead>
                    <tbody id="partnerDocsTbody">
                      <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px; font-weight: 600;">📋 Bi-Weekly Mental Health Assessment.pdf</td>
                        <td style="padding: 12px 16px;">Davis Behavioral Health</td>
                        <td style="padding: 12px 16px; color: var(--text-muted);">Sep 18, 2026</td>
                        <td style="padding: 12px 16px;"><span class="status-badge-live badge-compliant">✓ Reviewed by Lopez</span></td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue" onclick="window.notify?.info('Viewing Partner Clinical Document.')">Preview</button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- TAB 7: Location & Curfew Alerts Simulator (Requirement 4A, Document 1) -->
            <div class="portal-tab-section" id="tabSafetyTracking" style="display: none;">
              <h3 style="margin-bottom: 4px; color: #b91c1c;">Director Safety, Location & Curfew Console</h3>
              <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 20px;">
                Real-time GPS boundary tracking, frequented destination monitoring, and phase-based permission tapering.
              </p>

              <!-- Phase-Based Permission Tapering System (Document 1) -->
              <div class="card" style="padding: 20px; margin-bottom: 24px; background: #ffffff;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                  <div>
                    <h4 style="margin: 0; color: var(--color-primary); font-size: 1rem;">
                      Program Phase & Permission Tapering System
                    </h4>
                    <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 2px 0 0;">
                      Taper tracking and expand freedoms as residents demonstrate accountability across program phases.
                    </p>
                  </div>
                  <span class="status-badge-live badge-compliant" id="phaseStatusBadge">Phase 2: Reintegration Active</span>
                </div>

                <div class="phase-taper-selector">
                  <div class="phase-card" data-phase="1">
                    <div style="font-weight: 700; color: var(--color-primary); margin-bottom: 4px;">Phase 1: Intake</div>
                    <div style="font-size: 0.8125rem; color: #dc2626; font-weight: 600;">Curfew: 8:30 PM</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Continuous GPS • Escorted Outings Only</div>
                  </div>
                  <div class="phase-card active" data-phase="2">
                    <div style="font-weight: 700; color: var(--color-primary); margin-bottom: 4px;">Phase 2: Reintegration</div>
                    <div style="font-size: 0.8125rem; color: #16a34a; font-weight: 600;">Curfew: 10:00 PM</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Work & Class Geofenced • Service Passes</div>
                  </div>
                  <div class="phase-card" data-phase="3">
                    <div style="font-weight: 700; color: var(--color-primary); margin-bottom: 4px;">Phase 3: Independence</div>
                    <div style="font-size: 0.8125rem; color: #2563eb; font-weight: 600;">Curfew: 11:30 PM</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Tapered Check-In • Weekend Family Visits</div>
                  </div>
                </div>
              </div>

              <!-- Interactive Visual GPS Map Display (Document 1) -->
              <div class="portal-map-wrapper">
                <div class="map-radar-grid">
                  <!-- Simulated Map Grid & Base Marker -->
                  <div style="position: absolute; text-align: center; color: #94a3b8; font-size: 0.8125rem;">
                    <div style="font-weight: 700; color: #fff; font-size: 1rem; margin-bottom: 2px;">📍 Clean Pathways Kaysville Base</div>
                    <div>611 S 150 E, Kaysville, UT (Safe Zone Geofence: 2.5 Mile Radius)</div>
                  </div>
                  <!-- Pulsing Resident Location Pin -->
                  <div class="map-pin-pulse" style="top: 38%; left: 56%;" title="Resident Current Location"></div>
                  <!-- Status Overlay Pill -->
                  <div style="position: absolute; bottom: 16px; left: 16px; background: rgba(15,23,42,0.85); padding: 6px 14px; border-radius: var(--radius-full); font-size: 0.75rem; color: #82D200; border: 1px solid rgba(130,210,0,0.4); display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #82D200;"></span>
                    Live GPS Signal: High Precision (Davis Distribution Center Transit Route)
                  </div>
                </div>
              </div>

              <!-- Frequented Locations Manager (Document 1) -->
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                <h4 style="margin: 0; font-size: 1.05rem; color: var(--color-primary);">Authorized Frequented Locations</h4>
                <button type="button" class="btn btn-sm btn-outline-blue" id="btnOpenAddLocationModal">+ Add Destination</button>
              </div>

              <div class="frequented-loc-list" id="frequentedLocationsList">
                <div class="frequented-loc-item">
                  <div>
                    <div style="font-weight: 700; font-size: 0.875rem;">🏢 Davis County Distribution</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Employment • Mon–Thu 7:00 AM – 3:30 PM</div>
                  </div>
                  <span class="status-badge-live badge-compliant">Authorized</span>
                </div>
                <div class="frequented-loc-item">
                  <div>
                    <div style="font-weight: 700; font-size: 0.875rem;">⛪ Kaysville Bible Church</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Fellowship & Worship • Wed 6:30 PM</div>
                  </div>
                  <span class="status-badge-live badge-compliant">Authorized</span>
                </div>
                <div class="frequented-loc-item">
                  <div>
                    <div style="font-weight: 700; font-size: 0.875rem;">🏥 Davis Behavioral Health</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Clinical Therapy • Tue 4:00 PM</div>
                  </div>
                  <span class="status-badge-live badge-compliant">Authorized</span>
                </div>
                <div class="frequented-loc-item">
                  <div>
                    <div style="font-weight: 700; font-size: 0.875rem;">🏡 Approved Family Residence</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Weekend Leave Pass • Kaysville, UT</div>
                  </div>
                  <span class="status-badge-live badge-compliant">Phase 2 Pass</span>
                </div>
              </div>

              <div class="card" style="border: 2px solid #ef4444; padding: 20px; margin-top: 24px;">
                <h4 style="color: #b91c1c; margin-bottom: 6px;">Trigger Real-Time Curfew Breach Simulation</h4>
                <p style="font-size: 0.875rem; color: var(--text-body); margin-bottom: 14px;">
                  Test automated alert dispatch when student is outside approved geofence past curfew:
                </p>
                <button class="btn btn-sm" id="btnSimulateCurfewBreach" style="background: #dc2626; color: #fff;">
                  Simulate Curfew Breach (Out Past Curfew Alert)
                </button>
              </div>
            </div>

            <!-- TAB 8: Coursework Updates & Bulk Enrollment (Executive Director Update) -->
            <div class="portal-tab-section" id="tabCourseManager" style="display: none;">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
                <div>
                  <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <span style="font-size: 0.75rem; font-weight: 700; color: #166534; background: #dcfce7; padding: 2px 8px; border-radius: 4px;">FACILITATOR SELF-SERVICE</span>
                    <span style="font-size: 0.75rem; font-weight: 700; color: #4338ca; background: #e0e7ff; padding: 2px 8px; border-radius: 4px;">MULTI-STUDENT BATCH ENROLLMENT</span>
                  </div>
                  <h3 style="margin: 0; color: var(--color-primary);">Coursework Updates & Student Enrollment Manager</h3>
                  <p style="font-size: 0.875rem; color: var(--text-muted); margin: 3px 0 0;">
                    Manage course curriculum, assign due dates, and update multiple selected students simultaneously without developer assistance.
                  </p>
                </div>
                <div style="display: flex; gap: 8px;">
                  <button type="button" class="btn btn-sm btn-outline-blue" id="btnOpenAddCourseModal">
                    ➕ Add New Course Module
                  </button>
                  <button type="button" class="btn btn-sm btn-blue" id="btnRefreshRoster">
                    🔄 Refresh Roster
                  </button>
                </div>
              </div>

              <!-- Quick Instruction Card for Facilitators -->
              <div style="background: #f0fdf4; border: 1px solid #82D200; border-radius: var(--radius-md); padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 1.5rem;">💡</span>
                <div style="font-size: 0.84rem; color: #166534; line-height: 1.5;">
                  <strong>Facilitator Tip:</strong> Select one or more students from the roster below using the checkboxes, pick a coursework module from the dropdown, choose an upcoming due date, and click <strong>"Assign & Update Selected Students"</strong> to execute a batch enrollment instantly.
                </div>
              </div>

              <!-- Bulk Assignment Control Toolbar -->
              <div class="bulk-assign-toolbar">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                  <h4 style="margin: 0; color: var(--color-primary); font-size: 1rem; display: flex; align-items: center; gap: 8px;">
                    <span>⚡</span> Batch Coursework Assignment Tool
                  </h4>
                  <span id="selectedCountBadge" style="font-size: 0.8125rem; font-weight: 700; padding: 3px 10px; border-radius: var(--radius-full); background: #e2e8f0; color: #334155;">
                    0 Students Selected
                  </span>
                </div>

                <div class="bulk-assign-inputs">
                  <div>
                    <label class="form-label" style="font-size: 0.8125rem; font-weight: 600; margin-bottom: 6px;">
                      Select Coursework Module <span style="color: #dc2626;">*</span>
                    </label>
                    <select id="bulkCourseSelect" class="form-control" style="font-size: 0.875rem; padding: 10px 14px; background: #fff;">
                      <optgroup label="GSNL Curriculum (Group Studies New Life)">
                        <option value="Study 1: How Can I Know I’m a Christian?">Study 1: How Can I Know I’m a Christian?</option>
                        <option value="Study 2: A Quick Look at the Bible">Study 2: A Quick Look at the Bible</option>
                        <option value="Study 3: Attitudes">Study 3: Attitudes (Renewal & Mindset)</option>
                        <option value="Study 4: Temptation">Study 4: Temptation (Overcoming Strategies)</option>
                        <option value="Study 5: Successful Christian Living">Study 5: Successful Christian Living</option>
                      </optgroup>
                      <optgroup label="Life-Skills & Recovery Tracks">
                        <option value="Emotional Regulation & Anger Management">Life-Skills: Emotional Regulation & Anger Management</option>
                        <option value="Financial Literacy & Living on a Budget">Financial Literacy: Living on a Budget</option>
                        <option value="Relapse Prevention & Trigger Identification">Relapse Prevention & Trigger Identification</option>
                        <option value="Job Interview Prep & Workplace Ethics">Job Interview Prep & Workplace Ethics</option>
                      </optgroup>
                    </select>
                  </div>

                  <div>
                    <label class="form-label" style="font-size: 0.8125rem; font-weight: 600; margin-bottom: 6px;">
                      Assignment Due Date <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="date" id="bulkDueDateInput" class="form-control" style="font-size: 0.875rem; padding: 10px 14px; background: #fff;">
                  </div>

                  <div>
                    <button type="button" class="btn btn-accent" id="btnExecuteBulkAssign" style="width: 100%; white-space: nowrap; height: 42px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                      <span>⚡</span> Assign & Update Selected
                    </button>
                  </div>
                </div>

                <!-- Quick Date Presets -->
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                  <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;">Quick Due Date:</span>
                  <button type="button" class="btn btn-sm btn-outline-blue quick-date-btn" data-days="7" style="padding: 3px 10px; font-size: 0.75rem;">+ 1 Week</button>
                  <button type="button" class="btn btn-sm btn-outline-blue quick-date-btn" data-days="14" style="padding: 3px 10px; font-size: 0.75rem;">+ 2 Weeks</button>
                  <button type="button" class="btn btn-sm btn-outline-blue quick-date-btn" data-days="30" style="padding: 3px 10px; font-size: 0.75rem;">+ 1 Month</button>
                  <button type="button" class="btn btn-sm btn-outline-blue" id="btnSelectAllStudents" style="padding: 3px 10px; font-size: 0.75rem; margin-left: auto;">Select All Students</button>
                  <button type="button" class="btn btn-sm btn-outline-blue" id="btnClearSelectedStudents" style="padding: 3px 10px; font-size: 0.75rem;">Deselect All</button>
                </div>
              </div>

              <!-- Student Enrollment Roster Table -->
              <div class="card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color); margin-bottom: 28px;">
                <div style="padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                  <h4 style="margin: 0; font-size: 1rem; color: var(--color-primary);">Active Resident Student Enrollment Roster</h4>
                  <span style="font-size: 0.8125rem; color: var(--text-muted);">5 Students Currently Enrolled</span>
                </div>
                <div style="overflow-x: auto;">
                  <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                    <thead>
                      <tr style="background: #f1f5f9; border-bottom: 1px solid var(--border-color); text-align: left;">
                        <th style="padding: 12px 16px; width: 44px; text-align: center;">
                          <input type="checkbox" id="masterStudentCheck" title="Select All Students" style="cursor: pointer; width: 16px; height: 16px;">
                        </th>
                        <th style="padding: 12px 16px;">Student Name & Phase</th>
                        <th style="padding: 12px 16px;">Current Enrolled Coursework</th>
                        <th style="padding: 12px 16px;">Assignment Due Date</th>
                        <th style="padding: 12px 16px;">Progress</th>
                        <th style="padding: 12px 16px;">Facilitator</th>
                        <th style="padding: 12px 16px; text-align: right;">Action</th>
                      </tr>
                    </thead>
                    <tbody id="studentRosterTbody">
                      <!-- Row 1: John David -->
                      <tr class="student-check-row" data-student-id="1" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px; text-align: center;">
                          <input type="checkbox" class="student-row-check" data-student-id="1" style="cursor: pointer; width: 16px; height: 16px;">
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">John David</div>
                          <div style="font-size: 0.75rem; color: #16a34a; font-weight: 600;">Phase 2: Reintegration • ID: CP-084</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div class="student-course-title" style="font-weight: 600;">Study 1: How Can I Know I’m a Christian?</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">Lesson 3: Bible and Holy Spirit</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="student-due-badge status-badge-live badge-compliant" style="font-size: 0.75rem;">Due: Oct 24, 2026</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="background: #e2e8f0; border-radius: 999px; height: 8px; width: 70px; overflow: hidden;">
                              <div class="student-progress-bar" style="background: #82D200; height: 100%; width: 68%;"></div>
                            </div>
                            <span class="student-progress-pct" style="font-size: 0.75rem; font-weight: 700; color: var(--color-primary);">68%</span>
                          </div>
                        </td>
                        <td style="padding: 12px 16px; font-size: 0.8125rem; color: var(--text-muted);">Executive Director</td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue single-assign-btn" data-student-id="1" data-student-name="John David">Assign</button>
                        </td>
                      </tr>

                      <!-- Row 2: Marcus Vance -->
                      <tr class="student-check-row" data-student-id="2" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px; text-align: center;">
                          <input type="checkbox" class="student-row-check" data-student-id="2" style="cursor: pointer; width: 16px; height: 16px;">
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Marcus Vance</div>
                          <div style="font-size: 0.75rem; color: #dc2626; font-weight: 600;">Phase 1: Intake • ID: CP-092</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div class="student-course-title" style="font-weight: 600;">Study 1: How Can I Know I’m a Christian?</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">Lesson 1: Commitment of Mind and Will</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="student-due-badge status-badge-live badge-alert-soft" style="font-size: 0.75rem;">Due: Oct 28, 2026</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="background: #e2e8f0; border-radius: 999px; height: 8px; width: 70px; overflow: hidden;">
                              <div class="student-progress-bar" style="background: #3b82f6; height: 100%; width: 20%;"></div>
                            </div>
                            <span class="student-progress-pct" style="font-size: 0.75rem; font-weight: 700; color: var(--color-primary);">20%</span>
                          </div>
                        </td>
                        <td style="padding: 12px 16px; font-size: 0.8125rem; color: var(--text-muted);">Executive Director</td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue single-assign-btn" data-student-id="2" data-student-name="Marcus Vance">Assign</button>
                        </td>
                      </tr>

                      <!-- Row 3: Carlos Mendez -->
                      <tr class="student-check-row" data-student-id="3" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px; text-align: center;">
                          <input type="checkbox" class="student-row-check" data-student-id="3" style="cursor: pointer; width: 16px; height: 16px;">
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Carlos Mendez</div>
                          <div style="font-size: 0.75rem; color: #16a34a; font-weight: 600;">Phase 2: Reintegration • ID: CP-087</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div class="student-course-title" style="font-weight: 600;">Study 2: A Quick Look at the Bible</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">Lesson 8: The Prophets & New Testament</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="student-due-badge status-badge-live badge-compliant" style="font-size: 0.75rem;">Due: Oct 24, 2026</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="background: #e2e8f0; border-radius: 999px; height: 8px; width: 70px; overflow: hidden;">
                              <div class="student-progress-bar" style="background: #82D200; height: 100%; width: 85%;"></div>
                            </div>
                            <span class="student-progress-pct" style="font-size: 0.75rem; font-weight: 700; color: var(--color-primary);">85%</span>
                          </div>
                        </td>
                        <td style="padding: 12px 16px; font-size: 0.8125rem; color: var(--text-muted);">Sarah Jenkins</td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue single-assign-btn" data-student-id="3" data-student-name="Carlos Mendez">Assign</button>
                        </td>
                      </tr>

                      <!-- Row 4: Tyler Robinson -->
                      <tr class="student-check-row" data-student-id="4" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px; text-align: center;">
                          <input type="checkbox" class="student-row-check" data-student-id="4" style="cursor: pointer; width: 16px; height: 16px;">
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Tyler Robinson</div>
                          <div style="font-size: 0.75rem; color: #dc2626; font-weight: 600;">Phase 1: Intake • ID: CP-094</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div class="student-course-title" style="font-weight: 600;">Emotional Regulation & Anger Management</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">Worksheet 2: Identifying Trigger Points</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="student-due-badge status-badge-live badge-alert-soft" style="font-size: 0.75rem;">Due: Oct 30, 2026</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="background: #e2e8f0; border-radius: 999px; height: 8px; width: 70px; overflow: hidden;">
                              <div class="student-progress-bar" style="background: #f59e0b; height: 100%; width: 10%;"></div>
                            </div>
                            <span class="student-progress-pct" style="font-size: 0.75rem; font-weight: 700; color: var(--color-primary);">10%</span>
                          </div>
                        </td>
                        <td style="padding: 12px 16px; font-size: 0.8125rem; color: var(--text-muted);">David Reynolds (Mentor)</td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue single-assign-btn" data-student-id="4" data-student-name="Tyler Robinson">Assign</button>
                        </td>
                      </tr>

                      <!-- Row 5: Derek Wright -->
                      <tr class="student-check-row" data-student-id="5" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px; text-align: center;">
                          <input type="checkbox" class="student-row-check" data-student-id="5" style="cursor: pointer; width: 16px; height: 16px;">
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Derek Wright</div>
                          <div style="font-size: 0.75rem; color: #2563eb; font-weight: 600;">Phase 3: Independence • ID: CP-078</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div class="student-course-title" style="font-weight: 600;">Study 4: Temptation</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">Lesson 9: Overcoming Through Fellowship</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="student-due-badge status-badge-live badge-compliant" style="font-size: 0.75rem;">Due: Nov 02, 2026</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="background: #e2e8f0; border-radius: 999px; height: 8px; width: 70px; overflow: hidden;">
                              <div class="student-progress-bar" style="background: #82D200; height: 100%; width: 90%;"></div>
                            </div>
                            <span class="student-progress-pct" style="font-size: 0.75rem; font-weight: 700; color: var(--color-primary);">90%</span>
                          </div>
                        </td>
                        <td style="padding: 12px 16px; font-size: 0.8125rem; color: var(--text-muted);">Executive Director</td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue single-assign-btn" data-student-id="5" data-student-name="Derek Wright">Assign</button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Available Coursework Library Section -->
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                <h4 style="margin: 0; font-size: 1.05rem; color: var(--color-primary);">Available Coursework Library (Self-Service)</h4>
                <span style="font-size: 0.8125rem; color: var(--text-muted);">Facilitators can update lesson titles, due defaults & materials</span>
              </div>
              <div class="grid-3" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 14px; margin-bottom: 20px;">
                <div class="card" style="padding: 16px;">
                  <div style="font-size: 0.75rem; font-weight: 700; color: #166534; background: #dcfce7; display: inline-block; padding: 2px 8px; border-radius: 4px; margin-bottom: 6px;">GSNL 1</div>
                  <div style="font-weight: 700; font-size: 0.9375rem; color: var(--color-primary); margin-bottom: 4px;">How can I know I’m a Christian?</div>
                  <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 10px;">10 Lessons • Reading & Writing Guide</div>
                  <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.75rem; font-weight: 600; color: var(--color-primary);">2 Enrolled</span>
                    <button type="button" class="btn btn-sm btn-outline-blue" onclick="window.notify?.info('Opening Course Curriculum Editor')">Edit Course</button>
                  </div>
                </div>
                <div class="card" style="padding: 16px;">
                  <div style="font-size: 0.75rem; font-weight: 700; color: #166534; background: #dcfce7; display: inline-block; padding: 2px 8px; border-radius: 4px; margin-bottom: 6px;">GSNL 2</div>
                  <div style="font-weight: 700; font-size: 0.9375rem; color: var(--color-primary); margin-bottom: 4px;">A Quick Look at the Bible</div>
                  <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 10px;">10 Lessons • Old & New Testament Survey</div>
                  <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.75rem; font-weight: 600; color: var(--color-primary);">1 Enrolled</span>
                    <button type="button" class="btn btn-sm btn-outline-blue" onclick="window.notify?.info('Opening Course Curriculum Editor')">Edit Course</button>
                  </div>
                </div>
                <div class="card" style="padding: 16px;">
                  <div style="font-size: 0.75rem; font-weight: 700; color: #166534; background: #dcfce7; display: inline-block; padding: 2px 8px; border-radius: 4px; margin-bottom: 6px;">GSNL 3</div>
                  <div style="font-weight: 700; font-size: 0.9375rem; color: var(--color-primary); margin-bottom: 4px;">Attitudes & Renewal</div>
                  <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 10px;">10 Lessons • Philippians 2:5 Mindset</div>
                  <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.75rem; font-weight: 600; color: var(--color-primary);">0 Enrolled</span>
                    <button type="button" class="btn btn-sm btn-outline-blue" onclick="window.notify?.info('Opening Course Curriculum Editor')">Edit Course</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- TAB 9: User Profiles & Granular Permissions Administration (Executive Director Update) -->
            <div class="portal-tab-section" id="tabUserPermissions" style="display: none;">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
                <div>
                  <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <span style="font-size: 0.75rem; font-weight: 700; color: #4338ca; background: #e0e7ff; padding: 2px 8px; border-radius: 4px;">ADMINISTRATIVE CONTROL PANEL</span>
                    <span style="font-size: 0.75rem; font-weight: 700; color: #1e1b4b; background: #cbd5e1; padding: 2px 8px; border-radius: 4px;">ROLE-BASED ACCESS CONTROL</span>
                  </div>
                  <h3 style="margin: 0; color: var(--color-primary);">User Profiles & Permission Management</h3>
                  <p style="font-size: 0.875rem; color: var(--text-muted); margin: 3px 0 0;">
                    Manage user accounts, assign role permissions, and enforce data-sharing rules across all Clean Pathways participants.
                  </p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <button type="button" class="btn btn-sm btn-outline-blue" id="btnOpenCategoryRequestModal">
                    📋 Request / Select Categories
                  </button>
                  <button type="button" class="btn btn-sm btn-accent" id="btnOpenCreateUserModal">
                    ➕ Create User Profile
                  </button>
                </div>
              </div>

              <!-- Pending Approval Request Queue (Requirement: Student and Case Manager Category Requests Subject to Director Approval) -->
              <div class="approval-request-box" id="categoryApprovalAlertBox" style="margin-bottom: 16px; border-left-color: #2563eb; background: #eff6ff;">
                <div style="display: flex; align-items: flex-start; gap: 14px; max-width: 680px;">
                  <span style="font-size: 1.8rem;">📋</span>
                  <div>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 2px;">
                      <strong style="color: #1e40af; font-size: 0.95rem;">Category Permissions Selection (Awaiting Director Approval)</strong>
                      <span class="status-badge-live badge-alert-soft" id="catApprovalStatusBadge" style="font-size: 0.72rem; background: #dbeafe; color: #1e40af;">Awaiting Review</span>
                    </div>
                    <div style="font-size: 0.84rem; color: #1e3a8a; line-height: 1.5;" id="catApprovalDetails">
                      <strong>Submitted by:</strong> Case Manager (Sarah Jenkins, LCSW) for <strong>John David (Phase 2)</strong>.<br>
                      <strong>Selected Categories:</strong> 
                      <span class="tag-perm" style="background: #bfdbfe; color: #1e3a8a;">Curriculum (GSNL)</span>
                      <span class="tag-perm" style="background: #bfdbfe; color: #1e3a8a;">Life Skills</span>
                      <span class="tag-perm" style="background: #bfdbfe; color: #1e3a8a;">Employment</span>
                      <span class="tag-perm" style="background: #bfdbfe; color: #1e3a8a;">Budget & Direct Deposit</span>
                      <span class="tag-perm" style="background: #bfdbfe; color: #1e3a8a;">Family & Support</span><br>
                      <em>Policy Rule: Category selections by students and case managers must receive Director sign-off before permission tags sync to student dashboard.</em>
                    </div>
                  </div>
                </div>
                <div style="display: flex; gap: 8px; align-self: center;" id="catApprovalActionGroup">
                  <button type="button" class="btn btn-sm btn-outline-blue" id="btnRejectCategoryChange" style="border-color: #dc2626; color: #dc2626;">
                    ✕ Reject
                  </button>
                  <button type="button" class="btn btn-sm btn-accent" id="btnApproveCategoryChange">
                    ✓ Authorize & Approve
                  </button>
                </div>
              </div>

              <!-- Pending Student Profile Change Request Queue -->
              <div class="approval-request-box" id="studentApprovalAlertBox">
                <div style="display: flex; align-items: flex-start; gap: 14px; max-width: 650px;">
                  <span style="font-size: 1.8rem;">⚠️</span>
                  <div>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 2px;">
                      <strong style="color: #92400e; font-size: 0.95rem;">Pending Student Profile Change (Approval Required)</strong>
                      <span class="status-badge-live badge-alert-soft" id="pendingApprovalStatusBadge" style="font-size: 0.72rem;">1 Pending</span>
                    </div>
                    <div style="font-size: 0.84rem; color: #78350f; line-height: 1.5;" id="pendingApprovalDetails">
                      <strong>Student:</strong> John David (Phase 2 Resident) submitted an updated <strong>Workplace Address & Phone</strong>:<br>
                      <span style="color: #451a03; font-family: monospace; font-size: 0.8rem; background: #fef3c7; padding: 2px 6px; border-radius: 4px;">
                        "Davis County Logistics Center — 450 N Main St, Layton, UT | Contact: 801-555-0199"
                      </span><br>
                      <em>Policy Rule: Changes to student profiles require authorized sign-off from Case Manager (Sarah Jenkins) or Director (Executive Director) before syncing to GPS safe zones.</em>
                    </div>
                  </div>
                </div>
                <div style="display: flex; gap: 8px; align-self: center;" id="pendingApprovalActionGroup">
                  <button type="button" class="btn btn-sm btn-outline-blue" id="btnRejectStudentChange" style="border-color: #dc2626; color: #dc2626;">
                    ✕ Reject
                  </button>
                  <button type="button" class="btn btn-sm btn-accent" id="btnApproveStudentChange">
                    ✓ Authorize & Approve
                  </button>
                </div>
              </div>

              <!-- Mentor Privacy Policy Alert (Requirement: Mentors should only see info that student and case manager agreed to share) -->
              <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius-md); padding: 12px 18px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 1.4rem;">🤝</span>
                <div style="font-size: 0.8125rem; color: #1e40af; line-height: 1.4;">
                  <strong>Active Mentor Privacy Protocol:</strong> Mentors have tailored volunteer permissions. In accordance with Executive Director’s directives, mentors can strictly only view coursework progress and reflections that both the student and their case manager have consented to share.
                </div>
              </div>

              <!-- Executive Public Site Controls (Executive Director Directives: Board Recruitment & Employment Status Toggles) -->
              <div class="card" style="background: #f8fafc; border: 1.5px solid #c7d2fe; padding: 20px; margin-bottom: 24px; box-shadow: var(--shadow-sm);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; margin-bottom: 16px;">
                  <div>
                    <span style="background: #e0e7ff; color: #4338ca; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                      DIRECTOR EXECUTIVE CONTROLS
                    </span>
                    <h4 style="margin: 6px 0 2px; font-size: 1.15rem; color: var(--color-primary);">Public Website Recruitment & Hiring Status</h4>
                    <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 0;">
                      Control public application buttons on the website dynamically without requiring a developer.
                    </p>
                  </div>
                  <span class="status-badge-live badge-compliant" id="adminToggleSyncBadge">✓ Live Synced to Public Website</span>
                </div>

                <div class="grid-2" style="gap: 16px;">
                  <!-- Toggle 1: Board Member Recruitment -->
                  <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">🏛️ Board of Directors Recruitment</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);" id="boardRecruitStatusText">
                        Currently: <strong style="color: #16a34a;">OPEN</strong> (Public "Join Our Board – Apply Now" button visible)
                      </div>
                    </div>
                    <label class="switch-toggle">
                      <input type="checkbox" id="toggleAdminBoardRecruitment" checked>
                      <span class="switch-slider"></span>
                    </label>
                  </div>

                  <!-- Toggle 2: Employment / Hiring Status -->
                  <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                      <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">💼 Organizational Employment Status</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);" id="hiringStatusText">
                        Currently: <strong>GROWING OUR CAPACITY</strong> (Future expressions of interest)
                      </div>
                    </div>
                    <label class="switch-toggle">
                      <input type="checkbox" id="toggleAdminHiringStatus">
                      <span class="switch-slider"></span>
                    </label>
                  </div>
                </div>
              </div>

              <!-- Dashboard Profile Type Tiles (Requirement: Screen with tabs or dashboard tiles for different profile types) -->
              <div class="profile-tiles-grid" id="profileTilesGrid">
                <div class="profile-tile-card active" data-filter-role="all">
                  <div class="profile-tile-icon">🌐</div>
                  <div class="profile-tile-count" id="countAllUsers">14</div>
                  <div class="profile-tile-label">All Profiles</div>
                </div>
                <div class="profile-tile-card" data-filter-role="Student">
                  <div class="profile-tile-icon">🎓</div>
                  <div class="profile-tile-count" id="countStudents">5</div>
                  <div class="profile-tile-label">Students</div>
                </div>
                <div class="profile-tile-card" data-filter-role="Director">
                  <div class="profile-tile-icon">🛡️</div>
                  <div class="profile-tile-count" id="countDirectors">2</div>
                  <div class="profile-tile-label">Directors & Staff</div>
                </div>
                <div class="profile-tile-card" data-filter-role="Board">
                  <div class="profile-tile-icon">🏛️</div>
                  <div class="profile-tile-count" id="countBoard">2</div>
                  <div class="profile-tile-label">Board of Directors</div>
                </div>
                <div class="profile-tile-card" data-filter-role="Clinician">
                  <div class="profile-tile-icon">🏥</div>
                  <div class="profile-tile-count" id="countClinicians">2</div>
                  <div class="profile-tile-label">Clinicians</div>
                </div>
                <div class="profile-tile-card" data-filter-role="Probation">
                  <div class="profile-tile-icon">⚖️</div>
                  <div class="profile-tile-count" id="countProbation">1</div>
                  <div class="profile-tile-label">Probation Dept</div>
                </div>
                <div class="profile-tile-card" data-filter-role="Mentor">
                  <div class="profile-tile-icon">🤝</div>
                  <div class="profile-tile-count" id="countMentors">2</div>
                  <div class="profile-tile-label">Mentors & Partners</div>
                </div>
              </div>

              <!-- Search Bar & Filters Section (Requirement: search for users by name and manage specific permissions from one administrative section) -->
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 10px; flex: 1; min-width: 280px; max-width: 480px;">
                  <div style="position: relative; width: 100%;">
                    <input type="text" id="userDirectorySearch" class="form-control" placeholder="🔍 Search users by name, email, or username..." style="padding-left: 14px; font-size: 0.875rem;">
                  </div>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                  <span style="font-size: 0.8125rem; font-weight: 600; color: var(--text-muted);">Quick Filter:</span>
                  <select id="userRoleFilterDropdown" class="form-control" style="width: auto; font-size: 0.8125rem; padding: 6px 12px;">
                    <option value="all">All Profile Roles</option>
                    <option value="Student">Students Only</option>
                    <option value="Director">Directors & Case Managers</option>
                    <option value="Board">Board of Directors</option>
                    <option value="Clinician">Clinicians</option>
                    <option value="Probation">Probation Officers</option>
                    <option value="Mentor">Mentors & Volunteers</option>
                  </select>
                </div>
              </div>

              <!-- User Directory & Permissions Table -->
              <div class="card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color); margin-bottom: 24px;">
                <div style="overflow-x: auto;">
                  <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;" id="userDirectoryTable">
                    <thead>
                      <tr style="background: #f8fafc; border-bottom: 1px solid var(--border-color); text-align: left;">
                        <th style="padding: 12px 16px;">User & Email</th>
                        <th style="padding: 12px 16px;">Profile Role</th>
                        <th style="padding: 12px 16px;">Assigned Permissions Matrix</th>
                        <th style="padding: 12px 16px;">Access Scope</th>
                        <th style="padding: 12px 16px; text-align: right;">Action</th>
                      </tr>
                    </thead>
                    <tbody id="userDirectoryTbody">
                      <!-- Row 1: Executive Director -->
                      <tr class="user-row" data-role="Director" data-name="Executive Director" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Executive Director</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">president@cleanpathways.org • @anthonyl</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="background: #e0e7ff; color: #4338ca; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">Director / Admin</span>
                        </td>
                        <td style="padding: 12px 16px;" class="user-perms-cell">
                          <span class="tag-perm">Full System Admin</span>
                          <span class="tag-perm">GPS Override</span>
                          <span class="tag-perm">Approve Profiles</span>
                          <span class="tag-perm">Curriculum Manager</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Super Administrator</span>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="Executive Director" data-role="Director">⚙️ Permissions</button>
                        </td>
                      </tr>

                      <!-- Row: Pastor Robert Vance (Board Chairman - Executive Director Update) -->
                      <tr class="user-row" data-role="Board" data-name="Pastor Robert Vance" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Pastor Robert Vance</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">rvance@cleanpathways.org • Board Chairman</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="background: #ede9fe; color: #5b21b6; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">Board Member</span>
                        </td>
                        <td style="padding: 12px 16px;" class="user-perms-cell">
                          <span class="tag-perm">Board Meetings & Agendas</span>
                          <span class="tag-perm">Remote Voting & Motions</span>
                          <span class="tag-perm">Budget & Audit Oversight</span>
                          <span class="tag-perm">Governance Docs</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="status-badge-live badge-compliant" style="font-size: 0.72rem; background: #ede9fe; color: #5b21b6;">Board Governance Only</span>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="Pastor Robert Vance" data-role="Board">⚙️ Permissions</button>
                        </td>
                      </tr>

                      <!-- Row: Linda Myers, CPA (Board Treasurer - Executive Director Update) -->
                      <tr class="user-row" data-role="Board" data-name="Linda Myers, CPA" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Linda Myers, CPA</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">lmyers@myers-cpa.com • Board Treasurer</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="background: #ede9fe; color: #5b21b6; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">Board Member</span>
                        </td>
                        <td style="padding: 12px 16px;" class="user-perms-cell">
                          <span class="tag-perm">Financial Oversight</span>
                          <span class="tag-perm">Purchase Proposals</span>
                          <span class="tag-perm">Tax & IRS 990</span>
                          <span class="tag-perm">Remote Voting</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="status-badge-live badge-compliant" style="font-size: 0.72rem; background: #ede9fe; color: #5b21b6;">Board Governance Only</span>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="Linda Myers, CPA" data-role="Board">⚙️ Permissions</button>
                        </td>
                      </tr>

                      <!-- Row 2: Sarah Jenkins -->
                      <tr class="user-row" data-role="Clinician" data-name="Sarah Jenkins, LCSW" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Sarah Jenkins, LCSW</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">sjenkins@dbh-utah.gov • Case Manager</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="background: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">Clinician / Case Mgr</span>
                        </td>
                        <td style="padding: 12px 16px;" class="user-perms-cell">
                          <span class="tag-perm">UA Drug Screen Access</span>
                          <span class="tag-perm">Clinical Notes 2-Way</span>
                          <span class="tag-perm">Approve Profiles</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Davis Behavioral Health</span>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="Sarah Jenkins, LCSW" data-role="Clinician">⚙️ Permissions</button>
                        </td>
                      </tr>

                      <!-- Row 3: John David -->
                      <tr class="user-row" data-role="Student" data-name="John David" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">John David</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">johnd@cleanpathways.org • Resident #084</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="background: #dcfce7; color: #166534; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">Student (Phase 2)</span>
                        </td>
                        <td style="padding: 12px 16px;" class="user-perms-cell">
                          <span class="tag-perm">Curriculum Learner</span>
                          <span class="tag-perm">Financial Budgeting</span>
                          <span class="tag-perm">Reflection Journal</span>
                          <span class="tag-perm">GPS Transit Beacon</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Active Resident</span>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="John David" data-role="Student">⚙️ Permissions</button>
                        </td>
                      </tr>

                      <!-- Row 4: Officer Marcus Miller -->
                      <tr class="user-row" data-role="Probation" data-name="Officer Marcus Miller" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Officer Marcus Miller</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">mmiller@co.davis.ut.us • Court Liaison</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="background: #fef2f2; color: #991b1b; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">Probation Dept</span>
                        </td>
                        <td style="padding: 12px 16px;" class="user-perms-cell">
                          <span class="tag-perm">Curfew Compliance Logs</span>
                          <span class="tag-perm">Court Certificate Sync</span>
                          <span class="tag-perm">UA Drug Screen Verify</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="status-badge-live badge-alert-soft" style="font-size: 0.72rem;">Davis County Probation</span>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="Officer Marcus Miller" data-role="Probation">⚙️ Permissions</button>
                        </td>
                      </tr>

                      <!-- Row 5: David Reynolds -->
                      <tr class="user-row" data-role="Mentor" data-name="David Reynolds" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">David Reynolds</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">dreynolds@volunteer.org • Senior Mentor</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="background: #fef3c7; color: #92400e; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">Mentor / Volunteer</span>
                        </td>
                        <td style="padding: 12px 16px;" class="user-perms-cell">
                          <span class="tag-perm mentor-tag">Consented Reflections</span>
                          <span class="tag-perm mentor-tag">Consented Coursework</span>
                          <span class="tag-perm mentor-tag">Job Search Coach</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="font-size: 0.75rem; color: #b45309; font-weight: 600;">🔒 Student & Case Mgr Consented Only</span>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="David Reynolds" data-role="Mentor">⚙️ Permissions</button>
                        </td>
                      </tr>

                      <!-- Row 6: Marcus Vance -->
                      <tr class="user-row" data-role="Student" data-name="Marcus Vance" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Marcus Vance</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">marcusv@cleanpathways.org • Resident #092</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="background: #fee2e2; color: #991b1b; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">Student (Phase 1)</span>
                        </td>
                        <td style="padding: 12px 16px;" class="user-perms-cell">
                          <span class="tag-perm">Curriculum Learner</span>
                          <span class="tag-perm">GPS Continuous Beacon</span>
                          <span class="tag-perm">Reflection Journal</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="status-badge-live badge-alert-soft" style="font-size: 0.72rem;">Intake Resident</span>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="Marcus Vance" data-role="Student">⚙️ Permissions</button>
                        </td>
                      </tr>

                      <!-- Row 7: Dr. Michael Peterson -->
                      <tr class="user-row" data-role="Clinician" data-name="Dr. Michael Peterson" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;">
                          <div style="font-weight: 700; color: var(--color-primary);">Dr. Michael Peterson</div>
                          <div style="font-size: 0.75rem; color: var(--text-muted);">mpeterson@utahrecovery.org • Clinical Psychologist</div>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span style="background: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">Clinician / Doctor</span>
                        </td>
                        <td style="padding: 12px 16px;" class="user-perms-cell">
                          <span class="tag-perm">Psych Assessment 2-Way</span>
                          <span class="tag-perm">UA Drug Screen Review</span>
                        </td>
                        <td style="padding: 12px 16px;">
                          <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Private Practice Partner</span>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                          <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="Dr. Michael Peterson" data-role="Clinician">⚙️ Permissions</button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- TAB 10: Security, Audit Trail & Infrastructure Hub (Executive Director Security & Scalability Requirements) -->
            <div class="portal-tab-section director-only" id="tabSecurityAudit" style="display: none;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                <div>
                  <h3 style="margin-bottom: 4px; display: flex; align-items: center; gap: 8px;">
                    <span>🛡️</span> Security, Audit & Infrastructure Hub
                  </h3>
                  <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">
                    Enterprise Data Protection • AES-256 & TLS 1.3 Encryption • Immutable Audit Trail • App Sync Engine
                  </p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <button type="button" class="btn btn-sm btn-outline-blue" id="btnExportAuditLog">
                    📥 Export Audit Trail (CSV)
                  </button>
                  <button type="button" class="btn btn-sm btn-accent" id="btnTriggerAppSync">
                    🔄 Run 2-Way App Sync
                  </button>
                </div>
              </div>

              <!-- Top Security Infrastructure KPI Cards -->
              <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px;">
                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 16px; box-shadow: var(--shadow-sm);">
                  <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 6px;">Data Storage & Region</div>
                  <div style="font-size: 1.1rem; font-weight: 700; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                    <span>🇺🇸</span> US-West (AWS/Supabase)
                  </div>
                  <div style="font-size: 0.75rem; color: #16a34a; font-weight: 600; margin-top: 4px;">
                    🔒 AES-256 Encrypted at Rest
                  </div>
                </div>

                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 16px; box-shadow: var(--shadow-sm);">
                  <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 6px;">In-Transit Encryption</div>
                  <div style="font-size: 1.1rem; font-weight: 700; color: var(--color-primary); display: flex; align-items: center; gap: 6px;">
                    <span>🔐</span> HTTPS / TLS 1.3
                  </div>
                  <div style="font-size: 0.75rem; color: #16a34a; font-weight: 600; margin-top: 4px;">
                    ✓ 100% Forced SSL Pipeline
                  </div>
                </div>

                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 16px; box-shadow: var(--shadow-sm);">
                  <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 6px;">Mobile App 2-Way Sync</div>
                  <div style="font-size: 1.1rem; font-weight: 700; color: #0284c7; display: flex; align-items: center; gap: 6px;" id="appSyncStatusText">
                    <span class="live-dot" style="background: #10b981;"></span> Connected (Bearer Auth)
                  </div>
                  <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;" id="appLastSyncTimestamp">
                    Last 2-way sync: 42s ago
                  </div>
                </div>

                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 16px; box-shadow: var(--shadow-sm);">
                  <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 6px;">Brute-Force & Rate Limits</div>
                  <div style="font-size: 1.1rem; font-weight: 700; color: #15803d; display: flex; align-items: center; gap: 6px;">
                    <span>🛡️</span> Active (5 tries / 15m)
                  </div>
                  <div style="font-size: 0.75rem; color: #15803d; font-weight: 600; margin-top: 4px;">
                    0 Anomalous Blocks (All Clear)
                  </div>
                </div>
              </div>

              <!-- Section 1: Immutable Administrative Audit Trail -->
              <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                  <div>
                    <h4 style="margin: 0; color: var(--color-primary); font-size: 1.05rem; display: flex; align-items: center; gap: 6px;">
                      <span>📜</span> System Activity & Administrative Audit Log
                    </h4>
                    <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 2px 0 0;">
                      Tracks who accessed what, what was modified, and when (OWASP compliance).
                    </p>
                  </div>
                  <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="text" id="auditSearchInput" class="form-control form-control-sm" placeholder="🔍 Search audit events..." style="max-width: 200px;">
                    <select id="auditEventFilterSelect" class="form-control form-control-sm" style="max-width: 170px;">
                      <option value="all">All Audit Events</option>
                      <option value="Auth">Authentication & Logins</option>
                      <option value="Coursework">Coursework & Curriculum</option>
                      <option value="Permissions">Role & Permissions</option>
                      <option value="Clinical">Clinical / UA Drug Tests</option>
                      <option value="Sync">Mobile App Sync</option>
                      <option value="Privacy">Privacy & Deletion</option>
                    </select>
                  </div>
                </div>

                <div style="overflow-x: auto;">
                  <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.8125rem;">
                    <thead>
                      <tr style="background: #f8fafc; border-bottom: 2px solid var(--border-color); color: var(--text-muted);">
                        <th style="padding: 10px 14px; font-weight: 700;">Timestamp</th>
                        <th style="padding: 10px 14px; font-weight: 700;">Actor / User</th>
                        <th style="padding: 10px 14px; font-weight: 700;">Role</th>
                        <th style="padding: 10px 14px; font-weight: 700;">Action Performed</th>
                        <th style="padding: 10px 14px; font-weight: 700;">Resource Affected</th>
                        <th style="padding: 10px 14px; font-weight: 700;">IP Address</th>
                        <th style="padding: 10px 14px; font-weight: 700; text-align: right;">Status</th>
                      </tr>
                    </thead>
                    <tbody id="auditLogTableBody">
                      <!-- Populated dynamically via dashboard.js with initial verified records -->
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Section 2: Mobile App 2-Way Sync Engine & Deep Linking -->
              <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">
                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow-sm);">
                  <h4 style="margin: 0 0 10px; color: var(--color-primary); font-size: 1.05rem; display: flex; align-items: center; gap: 8px;">
                    <span>📱</span> Mobile App 2-Way Sync Diagnostics
                  </h4>
                  <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 0 0 16px;">
                    REST API token authorization, sync failure retry policies, and bi-directional updates.
                  </p>
                  
                  <div style="background: #f8fafc; border-radius: var(--radius-md); padding: 14px; font-size: 0.8125rem; margin-bottom: 14px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                      <span style="color: var(--text-muted);">API Token Type:</span>
                      <strong style="color: var(--color-primary);">Bearer JWT (HMAC-SHA256)</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                      <span style="color: var(--text-muted);">Active Sync Route:</span>
                      <code style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-size: 0.75rem;">/api/v1/sync/bi-directional</code>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                      <span style="color: var(--text-muted);">Sync Protocol:</span>
                      <span style="color: #16a34a; font-weight: 600;">Real-time Push + 15m Fallback</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                      <span style="color: var(--text-muted);">Failure Handling:</span>
                      <span style="color: var(--text-body);">Auto-Retry Queue (Exp. Backoff)</span>
                    </div>
                  </div>

                  <div style="font-size: 0.8125rem; font-weight: 700; color: var(--color-primary); margin-bottom: 8px;">
                    Website-to-App Deep Linking URLs:
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 8px;">
                    <a href="#" onclick="window.notify?.info('Simulated Deep Link: cleanpathways://curriculum/study-1\n\nIn live production, clicking this on a mobile device launches the Clean Pathways App directly to Study 1: How can I know I\'m a Christian?'); return false;" class="btn btn-sm btn-outline-blue" style="justify-content: flex-start;">
                      🔗 Open GSNL Curriculum in App (<code>cleanpathways://curriculum</code>)
                    </a>
                    <a href="#" onclick="window.notify?.info('Simulated Deep Link: cleanpathways://checkin/gps\n\nDirects resident smartphone app to trigger their radar beacon check-in.'); return false;" class="btn btn-sm btn-outline-blue" style="justify-content: flex-start;">
                      🔗 Open Resident Check-in Screen (<code>cleanpathways://checkin</code>)
                    </a>
                  </div>
                </div>

                <!-- Section 3: Staff Offboarding & Immediate Access Revocation -->
                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow-sm);">
                  <h4 style="margin: 0 0 10px; color: var(--color-primary); font-size: 1.05rem; display: flex; align-items: center; gap: 8px;">
                    <span>⛔</span> Staff Offboarding & Access Revocation
                  </h4>
                  <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 0 0 16px;">
                    When staff, volunteers, or interns leave, instantly invalidate all active sessions and API keys.
                  </p>

                  <form id="offboardStaffForm">
                    <div class="form-group" style="margin-bottom: 12px;">
                      <label class="form-label" style="font-weight: 600; font-size: 0.8125rem;">Select Staff / Volunteer Member</label>
                      <select id="offboardUserSelect" class="form-control form-control-sm" required>
                        <option value="">Choose account to offboard...</option>
                        <option value="Marcus Miller (Probation Liaison)">Marcus Miller (Probation Liaison)</option>
                        <option value="David Reynolds (Senior Mentor)">David Reynolds (Senior Mentor)</option>
                        <option value="Sarah Jenkins, MSW (Case Manager)">Sarah Jenkins, MSW (Case Manager)</option>
                        <option value="Dr. Michael Peterson (Clinician)">Dr. Michael Peterson (Clinician)</option>
                      </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                      <label class="form-label" style="font-weight: 600; font-size: 0.8125rem;">Departure Reason</label>
                      <select id="offboardReasonSelect" class="form-control form-control-sm">
                        <option value="Resignation / Routine Departure">Resignation / Routine Departure</option>
                        <option value="Volunteer Rotation Completed">Volunteer Rotation Completed</option>
                        <option value="Immediate Security Revocation">Immediate Security Revocation</option>
                        <option value="Role Transfer">Role Transfer</option>
                      </select>
                    </div>

                    <button type="submit" class="btn btn-sm btn-outline-blue" style="border-color: #dc2626; color: #dc2626; width: 100%;">
                      <span>🔒</span> Revoke All Sessions & Invalidate Tokens
                    </button>
                  </form>
                </div>
              </div>

              <!-- Section 4: Privacy Retention & Resident Deletion Requests ("Right to be Forgotten") -->
              <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow-sm);">
                  <h4 style="margin: 0 0 10px; color: var(--color-primary); font-size: 1.05rem; display: flex; align-items: center; gap: 8px;">
                    <span>🗑️</span> Data Retention & Deletion Requests
                  </h4>
                  <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 0 0 16px;">
                    Technical pipeline for resident "Right to be Forgotten" deletion requests (GDPR/HIPAA compliant).
                  </p>

                  <div style="background: #fffbeb; border: 1px solid #fef3c7; border-radius: var(--radius-md); padding: 12px; margin-bottom: 14px; font-size: 0.8125rem; color: #92400e;">
                    <strong>Retention Policy:</strong> Personal identifying data is retained during active program enrollment + 7 years post-graduation for non-profit state grant audits.
                  </div>

                  <form id="residentPurgeForm">
                    <div class="form-group" style="margin-bottom: 12px;">
                      <label class="form-label" style="font-weight: 600; font-size: 0.8125rem;">Select Discharged Resident Profile</label>
                      <select id="purgeResidentSelect" class="form-control form-control-sm" required>
                        <option value="">Select resident record...</option>
                        <option value="Marcus Vance (Discharged #092)">Marcus Vance (Discharged #092)</option>
                        <option value="Archived Resident Record #088">Archived Resident Record #088</option>
                        <option value="Archived Resident Record #074">Archived Resident Record #074</option>
                      </select>
                    </div>

                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 12px;">
                      <em>Note:</em> Strips all name, address, phone, and emergency contact details while preserving anonymized graduation metrics for board reporting.
                    </p>

                    <button type="submit" class="btn btn-sm btn-outline-blue" style="color: #b91c1c; border-color: #b91c1c; width: 100%;">
                      Anonymize PII & Archive Record 🔒
                    </button>
                  </form>
                </div>

                <!-- Section 5: Cryptographic Password Reset Dispatcher -->
                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow-sm);">
                  <h4 style="margin: 0 0 10px; color: var(--color-primary); font-size: 1.05rem; display: flex; align-items: center; gap: 8px;">
                    <span>🔑</span> Secure Cryptographic Password Reset
                  </h4>
                  <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 0 0 16px;">
                    Issues a single-use, 15-minute time-limited cryptographic token to the verified email.
                  </p>

                  <form id="securityPasswordResetForm">
                    <div class="form-group" style="margin-bottom: 12px;">
                      <label class="form-label" style="font-weight: 600; font-size: 0.8125rem;">User Account Email Address</label>
                      <input type="email" id="resetTargetEmailInput" class="form-control form-control-sm" placeholder="user@cleanpathways.org" required>
                    </div>

                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 14px; line-height: 1.5;">
                      🔒 Stored via <code>bcrypt</code> salted hashing. Reset tokens are cryptographically randomized with 256-bit entropy and automatically expire upon first use or after 15 minutes.
                    </div>

                    <button type="submit" class="btn btn-sm btn-accent" style="width: 100%;">
                      Send Encrypted One-Time Reset Link ✉️
                    </button>
                  </form>
                </div>
              </div>
            </div>

            <!-- TAB 11: Board of Directors Governance Portal (Executive Director Priority 1 Update) -->
            <div class="portal-tab-section board-feature" id="tabBoardPortal" style="display: none;">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
                <div>
                  <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 4px;">
                    <span style="background: #ede9fe; color: #5b21b6; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                      BOARD OF DIRECTORS GOVERNANCE
                    </span>
                    <span style="background: #e0e7ff; color: #4338ca; font-weight: 700; font-size: 0.75rem; padding: 3px 10px; border-radius: 4px;">
                      501(c)(3) FIDUCIARY OVERSIGHT
                    </span>
                  </div>
                  <h3 style="margin: 0; color: var(--color-primary);">Board Meetings, Decisions, and Fiduciary Oversight</h3>
                  <p style="font-size: 0.875rem; color: var(--text-muted); margin: 3px 0 0;">
                    Dedicated environment for Clean Pathways Board Members: meeting agendas, remote voting, resolutions, budget proposals, and secure document archives.
                  </p>
                </div>
                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                  <span class="status-badge-live badge-compliant" style="background: #dcfce7; color: #166534; font-size: 0.78rem;">
                    🟢 Quorum Active • 5 of 5 Board Seats Filled
                  </span>
                </div>
              </div>

              <!-- Confidentiality Notice (Executive Director Rule: Governance Only, No Resident Case Files) -->
              <div style="background: #eff6ff; border-left: 4px solid #4f46e5; border-radius: var(--radius-sm); padding: 12px 16px; margin-bottom: 24px; font-size: 0.8125rem; color: #1e40af; display: flex; align-items: flex-start; gap: 10px;">
                <span style="font-size: 1.25rem;">🏛️</span>
                <div>
                  <strong>Role-Based Governance Separation Policy:</strong> Board members have limited administrative permissions appropriate to fiduciary and governance responsibilities. In compliance with Executive Director's directives, board accounts do not have access to individual student medical, urinalysis, or clinical case records.
                </div>
              </div>

              <!-- SECTION 1: Board Meetings & Remote Participation -->
              <div class="card" style="margin-bottom: 24px; border: 1.5px solid var(--border-color); padding: 22px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                  <div>
                    <h4 style="margin: 0; font-size: 1.15rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
                      <span>📅</span> Upcoming Board Meeting & Remote Session
                    </h4>
                    <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
                      Access meeting packets, agenda items, and live video conference links.
                    </p>
                  </div>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <button type="button" class="btn btn-sm btn-outline-blue" id="btnDownloadBoardPacket">
                      📥 Download Q4 Board Packet (PDF)
                    </button>
                    <button type="button" class="btn btn-sm btn-accent" id="btnJoinRemoteMeeting">
                      🎥 Join Remote Session (Zoom)
                    </button>
                  </div>
                </div>

                <!-- Meeting Details Card -->
                <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px 20px; margin-bottom: 18px;">
                  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                    <div>
                      <span style="font-size: 0.75rem; font-weight: 700; color: #4338ca; background: #e0e7ff; padding: 2px 8px; border-radius: 4px;">REGULAR QUARTERLY SESSION</span>
                      <h4 style="font-size: 1.1rem; color: var(--color-primary); margin: 6px 0 2px;">
                        Q4 Governance & 2027 Annual Operating Budget Session
                      </h4>
                    </div>
                    <span style="font-weight: 700; color: #166534; font-size: 0.875rem;">
                      🗓️ Thursday, Dec 03, 2026 • 6:30 PM – 8:30 PM MST
                    </span>
                  </div>

                  <div style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 14px;">
                    <strong>Location:</strong> Clean Pathways Conference Room (611 S 150 E, Kaysville) & Remote Zoom Video Bridge (ID: <code>849-209-1100</code>)
                  </div>

                  <!-- Agenda Items -->
                  <div style="border-top: 1px solid var(--border-color); padding-top: 12px;">
                    <div style="font-weight: 700; font-size: 0.84rem; color: var(--color-primary); margin-bottom: 8px;">Order of Business & Meeting Agenda:</div>
                    <ol style="margin: 0 0 0 20px; font-size: 0.8125rem; color: var(--text-body); line-height: 1.6;">
                      <li><strong>Call to Order & Opening Prayer:</strong> Pastor Robert Vance, Board Chair (6:30 PM)</li>
                      <li><strong>Executive Director Report:</strong> Executive Director (Program Growth, Resident Outcomes, & Expansion) (6:40 PM)</li>
                      <li><strong>Fiduciary Audit & Bank Accounts Review:</strong> Linda Myers, CPA, Board Treasurer (7:05 PM)</li>
                      <li><strong>Formal Board Vote — Resolution 2026-08:</strong> Facility Lease Renewal & 16-Bed Expansion (7:30 PM)</li>
                      <li><strong>Major Purchase Consideration:</strong> Clean Pathways Resident Passenger Van Overhaul ($2,450) (7:50 PM)</li>
                      <li><strong>Executive Session & Closing Prayer:</strong> Board Members Only (8:15 PM)</li>
                    </ol>
                  </div>
                </div>

                <!-- Previous Minutes & Agendas Archive -->
                <div>
                  <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary); margin-bottom: 8px;">
                    📁 Previous Meeting Agendas & Official Minutes Archive:
                  </div>
                  <div class="grid-3" style="gap: 12px;">
                    <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 12px; display: flex; justify-content: space-between; align-items: center;">
                      <div>
                        <div style="font-weight: 600; font-size: 0.8125rem;">Q3 2026 Minutes</div>
                        <div style="font-size: 0.72rem; color: var(--text-muted);">Sept 10, 2026 • Approved</div>
                      </div>
                      <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.72rem; padding: 2px 8px;" onclick="window.notify?.info('Downloading Q3 2026 Official Approved Minutes PDF.');">PDF ↗</button>
                    </div>
                    <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 12px; display: flex; justify-content: space-between; align-items: center;">
                      <div>
                        <div style="font-weight: 600; font-size: 0.8125rem;">Q2 2026 Minutes</div>
                        <div style="font-size: 0.72rem; color: var(--text-muted);">June 11, 2026 • Approved</div>
                      </div>
                      <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.72rem; padding: 2px 8px;" onclick="window.notify?.info('Downloading Q2 2026 Official Approved Minutes PDF.');">PDF ↗</button>
                    </div>
                    <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 12px; display: flex; justify-content: space-between; align-items: center;">
                      <div>
                        <div style="font-weight: 600; font-size: 0.8125rem;">Q1 2026 Minutes</div>
                        <div style="font-size: 0.72rem; color: var(--text-muted);">March 12, 2026 • Approved</div>
                      </div>
                      <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.72rem; padding: 2px 8px;" onclick="window.notify?.info('Downloading Q1 2026 Official Approved Minutes PDF.');">PDF ↗</button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- SECTION 2: Board Voting & Remote Decisions Engine -->
              <div class="card" style="margin-bottom: 24px; border: 1.5px solid var(--border-color); padding: 22px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                  <div>
                    <h4 style="margin: 0; font-size: 1.15rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
                      <span>🗳️</span> Board Voting & Remote Resolutions
                    </h4>
                    <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
                      Cast remote votes on pending motions, review voting history, and verify corporate resolutions.
                    </p>
                  </div>
                  <span class="status-badge-live badge-alert-soft" id="boardVotePendingBadge" style="background: #fef3c7; color: #92400e;">
                    1 Item Awaiting Vote
                  </span>
                </div>

                <!-- Active Voting Card -->
                <div style="background: #fffbeb; border: 1.5px solid #fde68a; border-radius: var(--radius-md); padding: 18px 20px; margin-bottom: 20px;">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                    <div>
                      <span style="font-size: 0.72rem; font-weight: 700; color: #92400e; background: #fef3c7; padding: 2px 8px; border-radius: 4px;">ACTIVE RESOLUTION FOR BALLOT</span>
                      <h4 style="margin: 6px 0 2px; font-size: 1.1rem; color: #78350f;">
                        Resolution 2026-08: Authorization of 2027 Residential Facility Lease Renewal & 16-Bed Expansion
                      </h4>
                      <div style="font-size: 0.78rem; color: var(--text-muted);">
                        Moved by: <strong>Pastor Robert Vance (Chair)</strong> • Seconded by: <strong>Linda Myers, CPA</strong>
                      </div>
                    </div>
                    <div style="text-align: right;">
                      <span style="font-size: 0.78rem; font-weight: 600; color: #92400e;">Vote Deadline: Dec 03, 2026</span>
                    </div>
                  </div>

                  <p style="font-size: 0.84rem; color: #451a03; line-height: 1.5; margin-bottom: 14px;">
                    <em>"Resolved, that the Board of Directors of Clean Pathways hereby authorizes Executive Director Executive Director to execute the 12-month facility lease renewal with Wasatch Property Group LLC for 611 S 150 E, Kaysville, UT, at the negotiated rate of $3,200.00/month, and to execute fire/safety modifications expanding resident capacity from 12 to 16 beds."</em>
                  </p>

                  <div style="background: #ffffff; border-radius: var(--radius-sm); padding: 12px 16px; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <div>
                      <div style="font-weight: 700; font-size: 0.8125rem; color: var(--color-primary);">Your Ballot Status:</div>
                      <div style="font-size: 0.75rem; color: var(--text-muted);" id="userVoteStatus">Awaiting your ballot submission</div>
                    </div>
                    <div style="display: flex; gap: 8px;" id="boardVoteActionGroup">
                      <button type="button" class="btn btn-sm btn-accent" id="btnVoteYes">
                        ✓ Vote YES (Approve)
                      </button>
                      <button type="button" class="btn btn-sm btn-outline-blue" id="btnVoteNo" style="border-color: #dc2626; color: #dc2626;">
                        ✕ Vote NO (Dissent)
                      </button>
                      <button type="button" class="btn btn-sm btn-outline-blue" id="btnVoteAbstain">
                        ⚪ Abstain
                      </button>
                    </div>
                  </div>

                  <!-- Tally Bar -->
                  <div style="font-size: 0.75rem; color: #92400e; margin-bottom: 6px; display: flex; justify-content: space-between;">
                    <span id="boardTallyText">Quorum Tally: 4 of 5 Board Members Voted (4 Yes, 0 No, 0 Abstain)</span>
                    <span>80% Participation</span>
                  </div>
                  <div style="background: #fde68a; height: 8px; border-radius: var(--radius-full); overflow: hidden;">
                    <div style="background: #16a34a; width: 80%; height: 100%;" id="boardTallyBar"></div>
                  </div>
                </div>

                <!-- Voting History & Approved Decisions -->
                <div>
                  <h5 style="margin: 0 0 10px; font-size: 0.88rem; color: var(--color-primary);">
                    📜 Historical Approved Board Decisions & Resolutions:
                  </h5>
                  <div style="overflow-x: auto; border: 1px solid var(--border-color); border-radius: var(--radius-md);">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.8125rem;">
                      <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid var(--border-color); text-align: left;">
                          <th style="padding: 10px 14px;">Resolution ID</th>
                          <th style="padding: 10px 14px;">Title & Action Summary</th>
                          <th style="padding: 10px 14px;">Date Approved</th>
                          <th style="padding: 10px 14px;">Result</th>
                          <th style="padding: 10px 14px; text-align: right;">Official Record</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                          <td style="padding: 10px 14px; font-weight: 700; color: #4338ca;">Res 2026-07</td>
                          <td style="padding: 10px 14px;">Authorization of U.S. Bank Custodial Escrow Account for Resident Earned Wages</td>
                          <td style="padding: 10px 14px; color: var(--text-muted);">Oct 14, 2026</td>
                          <td style="padding: 10px 14px;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Passed (5-0)</span></td>
                          <td style="padding: 10px 14px; text-align: right;"><button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.7rem; padding: 2px 6px;" onclick="window.notify?.info('Viewing Resolution 2026-07 Signed Certificate.');">View Signed PDF</button></td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                          <td style="padding: 10px 14px; font-weight: 700; color: #4338ca;">Res 2026-06</td>
                          <td style="padding: 10px 14px;">Formal Adoption of 2026-2027 Teen Challenge GSNL Curriculum Licensing Agreement</td>
                          <td style="padding: 10px 14px; color: var(--text-muted);">Sept 10, 2026</td>
                          <td style="padding: 10px 14px;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Passed (5-0)</span></td>
                          <td style="padding: 10px 14px; text-align: right;"><button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.7rem; padding: 2px 6px;" onclick="window.notify?.info('Viewing Resolution 2026-06 Signed Certificate.');">View Signed PDF</button></td>
                        </tr>
                        <tr>
                          <td style="padding: 10px 14px; font-weight: 700; color: #4338ca;">Res 2026-05</td>
                          <td style="padding: 10px 14px;">Annual Reappointment of Executive Officers & Fiduciary Committee Assignments</td>
                          <td style="padding: 10px 14px; color: var(--text-muted);">June 11, 2026</td>
                          <td style="padding: 10px 14px;"><span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">Passed (Unanimous)</span></td>
                          <td style="padding: 10px 14px; text-align: right;"><button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.7rem; padding: 2px 6px;" onclick="window.notify?.info('Viewing Resolution 2026-05 Signed Certificate.');">View Signed PDF</button></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <!-- SECTION 3: Budget & Financial Oversight (Board Level) -->
              <div class="card" style="margin-bottom: 24px; border: 1.5px solid var(--border-color); padding: 22px;">
                <h4 style="margin: 0 0 14px; font-size: 1.15rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
                  <span>💰</span> Budget Proposals & Major Expenditure Oversight
                </h4>
                
                <div class="grid-3" style="gap: 14px; margin-bottom: 20px;">
                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px;">
                    <div style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Approved FY2026 Operating Budget</div>
                    <div style="font-size: 1.35rem; font-weight: 800; color: var(--color-primary); margin: 3px 0;">$380,000.00</div>
                    <div style="font-size: 0.72rem; color: #166534;">Approved by Board Resolution 2025-11</div>
                  </div>
                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px;">
                    <div style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Actual YTD Expenditures (Q1-Q3)</div>
                    <div style="font-size: 1.35rem; font-weight: 800; color: #4338ca; margin: 3px 0;">$294,200.00</div>
                    <div style="font-size: 0.72rem; color: var(--text-muted);">77.4% Budget Utilization (On Track)</div>
                  </div>
                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 14px;">
                    <div style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Remaining Operating Reserve</div>
                    <div style="font-size: 1.35rem; font-weight: 800; color: #166534; margin: 3px 0;">$85,800.00</div>
                    <div style="font-size: 0.72rem; color: #166534;">Prudent Operating Buffer Confirmed</div>
                  </div>
                </div>

                <!-- Purchase Proposal Requiring Board Review -->
                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px;">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                    <div>
                      <span style="font-size: 0.72rem; font-weight: 700; color: #92400e; background: #fef3c7; padding: 2px 8px; border-radius: 4px;">EXPENDITURE REQUIRING BOARD ACTION</span>
                      <h5 style="margin: 4px 0 2px; font-size: 1rem; color: var(--color-primary);">
                        Clean Pathways Passenger Van Comprehensive Maintenance & Winter Tire Replacement
                      </h5>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">
                        Quote Vendor: <strong>Les Schwab Tire Centers (Layton)</strong> • Amount: <strong>$2,450.00</strong>
                      </div>
                    </div>
                    <span class="status-badge-live badge-alert-soft" id="vanProposalStatusBadge" style="background: #fef3c7; color: #92400e;">
                      Pending Board Approval
                    </span>
                  </div>

                  <p style="font-size: 0.8125rem; color: var(--text-body); margin-bottom: 12px; line-height: 1.45;">
                    Essential safety service for resident transportation to evening church fellowship, probation reporting, and Wasatch Logistics shift routes during Northern Utah winter road conditions.
                  </p>

                  <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;" id="vanProposalActionGroup">
                    <button type="button" class="btn btn-sm btn-accent" id="btnApproveVanExpenditure">
                      ✓ Authorize Expenditure ($2,450.00)
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-blue" onclick="window.notify?.info('Viewing attached quote: Les_Schwab_Van_Estimate_8492.pdf');">
                      📄 Review Detailed Vendor Quote
                    </button>
                  </div>
                </div>
              </div>

              <!-- SECTION 4: Secure Board Document Storage -->
              <div class="card" style="border: 1.5px solid var(--border-color); padding: 22px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                  <div>
                    <h4 style="margin: 0; font-size: 1.15rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
                      <span>📁</span> Secure Board Document Storage & Fiduciary Archive
                    </h4>
                    <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
                      Governance guidelines, bylaws, IRS tax determination, and certified financial audits.
                    </p>
                  </div>
                  <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">256-Bit Encrypted Vault</span>
                </div>

                <div class="grid-2" style="gap: 14px;">
                  
                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 14px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                      <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">IRS 501(c)(3) Tax Exemption Determination</div>
                      <div style="font-size: 0.72rem; color: var(--text-muted);">Federal Non-Profit Tax Status Letter • Form 1023 Archive</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-blue" onclick="window.notify?.info('Opening IRS_501c3_Determination_Letter.pdf');">View PDF</button>
                  </div>

                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 14px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                      <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">Clean Pathways Corporate Bylaws & Governance</div>
                      <div style="font-size: 0.72rem; color: var(--text-muted);">Adopted Corporate Bylaws & Board Governance Standards</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-blue" onclick="window.notify?.info('Opening Clean_Pathways_Official_Bylaws_2024.pdf');">View PDF</button>
                  </div>

                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 14px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                      <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">IRS Form 990 Annual Informational Return</div>
                      <div style="font-size: 0.72rem; color: var(--text-muted);">Fiscal Year 2025 Public Inspection Copy</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-blue" onclick="window.notify?.info('Opening Form_990_CleanPathways_FY2025.pdf');">View PDF</button>
                  </div>

                  <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 14px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                      <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">Board Ethics & Conflict of Interest Policy</div>
                      <div style="font-size: 0.72rem; color: var(--text-muted);">Annual Signed Compliance Statements by Board Members</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-blue" onclick="window.notify?.info('Opening Conflict_of_Interest_Whistleblower_Policy.pdf');">View PDF</button>
                  </div>

                </div>
              </div>

            </div>

          </div> <!-- end portal-content-body -->
        </div> <!-- end portal-grid-layout -->
      </div> <!-- end portal-container -->
    </div> <!-- end container -->

  <!-- Modal 1: Document Upload Modal -->
  <div id="documentUploadModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>📄</span> Upload Student Coursework / Document
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
            Secure file submission for student profiles, mentor review, or court compliance.
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseUploadModal" aria-label="Close modal">&times;</button>
      </div>

      <form id="uploadDocForm">
        <div class="portal-modal-body">
          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Document Category <span style="color: #dc2626;">*</span></label>
            <select id="docCategorySelect" class="form-control" required style="width: 100%;">
              <option value="Homework">📚 Homework / Life-Skills Assignment</option>
              <option value="Court / Probation">⚖️ Court / Probation Compliance Proof</option>
              <option value="Employment">💼 Employment Verification / Pay Stub</option>
              <option value="Drug Screen / UA">🧪 Drug Screen / UA Lab Result</option>
              <option value="Reflection Journal">📝 Weekly Reflection & Accountability Journal</option>
              <option value="Identification / Legal">📋 General Legal / Identification</option>
            </select>
          </div>

          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Document Title / Assignment Name <span style="color: #dc2626;">*</span></label>
            <input type="text" id="docTitleInput" class="form-control" placeholder="e.g., Module 2: Emotional Regulation Worksheet" required style="width: 100%;">
          </div>

          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Staff Note / Student Reflection Summary</label>
            <textarea id="docNotesInput" class="form-control" rows="2" placeholder="Brief notes regarding coursework completion or compliance check..."></textarea>
          </div>

          <!-- Drag and Drop Dropzone -->
          <div class="doc-upload-dropzone" id="docDropzone">
            <input type="file" id="portalFileInput" style="display: none;" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
            <div id="dropzonePrompt">
              <div style="font-size: 2.2rem; margin-bottom: 6px;">📁</div>
              <div style="font-weight: 600; color: var(--color-primary); margin-bottom: 4px;">
                Drag & drop document here, or <span style="color: #2563eb; text-decoration: underline; cursor: pointer;" id="btnBrowseFile">browse files</span>
              </div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">
                Supported formats: PDF, DOCX, JPG, PNG (Max: 15 MB)
              </div>
            </div>

            <!-- Selected File Preview Chip -->
            <div id="selectedFileInfo" style="display: none; background: #f0fdf4; border: 1px solid #82D200; border-radius: var(--radius-md); padding: 10px 14px; align-items: center; justify-content: space-between; margin-top: 10px;">
              <div style="display: flex; align-items: center; gap: 10px; text-align: left;">
                <span style="font-size: 1.5rem;">📄</span>
                <div>
                  <div id="selectedFileName" style="font-weight: 700; font-size: 0.875rem; color: #166534;">file.pdf</div>
                  <div id="selectedFileSize" style="font-size: 0.75rem; color: #15803d;">0 KB</div>
                </div>
              </div>
              <button type="button" id="btnRemoveSelectedFile" style="background: none; border: none; color: #dc2626; cursor: pointer; font-size: 1.25rem; font-weight: 700;">&times;</button>
            </div>
          </div>

          <!-- Animated Upload Progress Bar -->
          <div id="uploadProgressBarContainer" style="display: none; margin-top: 16px;">
            <div style="display: flex; justify-content: space-between; font-size: 0.75rem; margin-bottom: 4px;">
              <span style="color: var(--color-primary); font-weight: 600;">Encrypting & Uploading to Secure Database...</span>
              <span id="uploadProgressPercent" style="font-weight: 700; color: var(--color-accent-dark);">0%</span>
            </div>
            <div style="background: #e2e8f0; height: 8px; border-radius: 4px; overflow: hidden;">
              <div id="uploadProgressBar" style="width: 0%; height: 100%; background: var(--color-accent); transition: width 0.25s ease;"></div>
            </div>
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelUpload">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSubmitUpload">
            <span>🚀</span> Complete Upload
          </button>
        </div>
      </form>
    </div>
  </div>

  

  <!-- Modal 2: Document Preview Modal -->
  <div id="documentPreviewModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog" style="max-width: 660px;">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.15rem; color: var(--color-primary);" id="previewDocTitle">Document Verification Viewer</h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;" id="previewDocSubtitle">Student: John D. • Clean Pathways Kaysville</p>
        </div>
        <button type="button" class="portal-modal-close" id="btnClosePreviewModal" aria-label="Close modal">&times;</button>
      </div>
      <div class="portal-modal-body" style="background: #f8fafc; padding: 20px;">
        <div class="document-mock-viewer">
          <div class="mock-doc-header">
            <div class="mock-doc-logo">CLEAN PATHWAYS • VERIFIED DOCUMENT</div>
            <span class="status-badge-live badge-compliant" id="previewDocStatus">✓ Verified On File</span>
          </div>
          <div class="mock-doc-content">
            <h3 id="previewDocMainTitle" style="color: var(--color-primary); margin: 0 0 6px;">Module 2 Worksheet</h3>
            <p style="color: var(--text-muted); font-size: 0.8125rem; margin-bottom: 16px;" id="previewDocMeta">Category: Homework • Uploaded: Sep 22, 2026</p>
            <div class="mock-doc-sheet">
              <div style="display: flex; gap: 8px; margin-bottom: 8px; font-size: 0.875rem;">
                <span style="font-weight: 700; color: #475569;">Resident Name:</span>
                <span>John D. (Bed #4, Kaysville Residence)</span>
              </div>
              <div style="display: flex; gap: 8px; margin-bottom: 8px; font-size: 0.875rem;">
                <span style="font-weight: 700; color: #475569;">Direct Supervisor:</span>
                <span>Executive Director, Director</span>
              </div>
              <div style="display: flex; gap: 8px; margin-bottom: 12px; font-size: 0.875rem;">
                <span style="font-weight: 700; color: #475569;">Verification Signature:</span>
                <span style="color: #059669; font-weight: 600;">✓ Cryptographically Signed (Clean Pathways CRM)</span>
              </div>
              <div style="padding: 12px; background: #f1f5f9; border-radius: 6px; font-size: 0.8125rem; line-height: 1.6; color: #334155;" id="previewDocNotes">
                Verified compliance submission. Student has satisfactorily reviewed all module questions with their assigned mentor.
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="portal-modal-footer">
        <button type="button" class="btn btn-sm btn-outline-blue" id="btnClosePreviewBtn">Close Viewer</button>
        <button type="button" class="btn btn-sm btn-blue" id="btnDownloadMockDoc">
          📥 Download File
        </button>
      </div>
    </div>
  </div>

  <!-- Modal 3: Log New Employment Application Modal -->
  <div id="logApplicationModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>💼</span> Log Employment Application / Interview
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
            Track work-search progress, employer outreach, and curfew-compliant scheduling.
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseLogAppModal" aria-label="Close modal">&times;</button>
      </div>

      <form id="logApplicationForm">
        <div class="portal-modal-body">
          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div class="form-group">
              <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Company / Employer Name <span style="color: #dc2626;">*</span></label>
              <input type="text" id="appEmployerInput" class="form-control" placeholder="e.g., Layton Manufacturing" required>
            </div>
            <div class="form-group">
              <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Position / Job Title <span style="color: #dc2626;">*</span></label>
              <input type="text" id="appRoleInput" class="form-control" placeholder="e.g., Warehouse Tech ($19.00/hr)" required>
            </div>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div class="form-group">
              <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Application / Interview Date <span style="color: #dc2626;">*</span></label>
              <input type="date" id="appDateInput" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Current Status <span style="color: #dc2626;">*</span></label>
              <select id="appStatusSelect" class="form-control" required>
                <option value="Application Submitted">Applied (Pending Review)</option>
                <option value="Interview Scheduled">Interview Scheduled</option>
                <option value="Offer Accepted">Offer Accepted / Employed</option>
                <option value="Follow-Up Required">Follow-Up Required</option>
              </select>
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Interviewer / Contact Person & Notes</label>
            <input type="text" id="appContactInput" class="form-control" placeholder="e.g., Spoke with Sarah in HR • Follow up Friday morning">
          </div>

          <div style="background: #f0fdf4; border: 1px solid #82D200; border-radius: var(--radius-md); padding: 12px; margin-top: 8px;">
            <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 0.8125rem; color: #166534; font-weight: 600; margin: 0;">
              <input type="checkbox" id="appCurfewCheck" checked style="margin-top: 2px;">
              <span>Work hours & transit route are verified compliant with Clean Pathways residential curfew (10:00 PM).</span>
            </label>
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelLogApp">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSubmitLogApp">
            <span>💾</span> Save Application to Log
          </button>
        </div>
      </form>
    </div>
  </div>

  

  <!-- Modal 4: Staff Curriculum Editor Modal (Document 1 & 2) -->
  <div id="curriculumEditModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog" style="max-width: 620px;">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>✏️</span> Staff Course & Curriculum Editor
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
            Director & Staff back-end management for courses, lessons, memory verses, and due dates.
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseCurriculumEditModal" aria-label="Close modal">&times;</button>
      </div>

      <form id="curriculumEditForm">
        <div class="portal-modal-body">
          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Select Study Module <span style="color: #dc2626;">*</span></label>
            <select id="editStudySelect" class="form-control" required>
              <option value="1">Study 1: How can I know I’m a Christian?</option>
              <option value="2">Study 2: A Quick Look at the Bible</option>
              <option value="3">Study 3: Attitudes</option>
              <option value="4">Study 4: Temptation</option>
              <option value="5">Study 5: Successful Christian Living</option>
            </select>
          </div>

          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Course / Study Name <span style="color: #dc2626;">*</span></label>
            <input type="text" id="editCourseNameInput" class="form-control" value="How can I know I’m a Christian?" required>
          </div>

          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Course Description / Theme</label>
            <textarea id="editCourseDescInput" class="form-control" rows="2">Developing a personal relationship with God • Student Manual & Guide</textarea>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div class="form-group">
              <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Assigned Due Date</label>
              <input type="date" id="editCourseDueDate" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Number of Lessons</label>
              <input type="number" id="editCourseLessonsCount" class="form-control" value="10" min="1">
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Key Memory Verses & Quizzes</label>
            <input type="text" id="editCourseVersesInput" class="form-control" value="Romans 8:16, John 1:12, James 1:5-6">
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelCurriculumEdit">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSaveCurriculumEdit">
            <span>💾</span> Save Curriculum Changes
          </button>
        </div>
      </form>
    </div>
  </div>

  

  <!-- Modal 5: Digital Certificate of Completion (Document 2) -->
  <div id="certificateModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog" style="max-width: 680px;">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>🎓</span> Official Digital Certificate of Completion
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
            Verifiable digital credential for courts, probation officers, employers, and family.
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseCertificateModal" aria-label="Close modal">&times;</button>
      </div>

      <div class="portal-modal-body" style="background: #f8fafc; padding: 24px;">
        <div class="certificate-preview-sheet" id="printableCertificate">
          <div class="certificate-seal">🏆</div>
          <div style="font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--color-primary); font-weight: 800; margin-bottom: 6px;">
            Clean Pathways Residential Discipleship
          </div>
          <div style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 16px;">
            Kaysville, Davis County, Utah • 501(c)(3) Ministry
          </div>

          <h2 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.6rem; margin-bottom: 12px; font-weight: 800;">
            CERTIFICATE OF COMPLETION
          </h2>

          <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 8px;">This is proudly presented to:</p>
          <div style="font-size: 1.75rem; font-family: var(--font-heading); font-weight: 800; color: #1e1b4b; margin-bottom: 14px; border-bottom: 2px solid var(--color-accent); display: inline-block; padding-bottom: 4px;">
            John David
          </div>

          <p style="font-size: 0.9375rem; color: var(--text-body); max-width: 500px; margin: 0 auto 20px; line-height: 1.6;">
            Having successfully satisfied all requirements, coursework, memory verses, and community service hours for:
          </p>

          <div style="background: #eef2ff; border: 1px solid #c7d2fe; border-radius: var(--radius-md); padding: 10px 16px; margin: 0 auto 24px; max-width: 480px;">
            <strong style="color: var(--color-primary); font-size: 1rem;">Group Studies for New Life in Christ (GSNL)</strong><br>
            <span style="font-size: 0.8125rem; color: #4338ca;">Foundational Christian Discipleship & Life-Skills Curriculum</span>
          </div>

          <div style="display: flex; justify-content: space-around; align-items: flex-end; margin-top: 24px; border-top: 1px solid #e2e8f0; padding-top: 18px;">
            <div>
              <div style="font-family: cursive; font-size: 1.35rem; color: var(--color-primary); margin-bottom: 2px;">Executive Director</div>
              <div style="font-size: 0.75rem; color: var(--text-muted); border-top: 1px solid #94a3b8; padding-top: 4px;">
                Executive Director, Director
              </div>
            </div>
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: #16a34a; margin-bottom: 2px;">October 7, 2026</div>
              <div style="font-size: 0.75rem; color: var(--text-muted); border-top: 1px solid #94a3b8; padding-top: 4px;">
                Date of Issue
              </div>
            </div>
            <div>
              <div style="font-size: 0.8125rem; font-weight: 700; color: #0284c7; margin-bottom: 2px;">CP-GSNL-84920</div>
              <div style="font-size: 0.75rem; color: var(--text-muted); border-top: 1px solid #94a3b8; padding-top: 4px;">
                Verification ID
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="portal-modal-footer">
        <button type="button" class="btn btn-sm btn-outline-blue" id="btnDownloadCertPdf">📥 Download Digital Certificate</button>
        <button type="button" class="btn btn-sm btn-blue" id="btnPrintCert">🖨️ Print Certificate</button>
        <button type="button" class="btn btn-sm btn-accent" id="btnSendCertAuthorities">📤 Transmit to Court / PO</button>
      </div>
    </div>
  </div>

  <!-- Modal 6: Add Frequented Destination Modal (Document 1) -->
  <div id="frequentedLocationModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>📍</span> Add Authorized Frequented Destination
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
            Register employment, class, worship, or approved family addresses in geofencing system.
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseAddLocationModal" aria-label="Close modal">&times;</button>
      </div>

      <form id="addLocationForm">
        <div class="portal-modal-body">
          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Destination Name <span style="color: #dc2626;">*</span></label>
            <input type="text" id="newLocNameInput" class="form-control" placeholder="e.g. Weber State Adult Education" required>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div class="form-group">
              <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Destination Category <span style="color: #dc2626;">*</span></label>
              <select id="newLocCategorySelect" class="form-control" required>
                <option value="Employment">💼 Employment / Work</option>
                <option value="Education">🎓 Education / Classes</option>
                <option value="Worship">⛪ Church / Fellowship</option>
                <option value="Counseling">🏥 Clinical Counseling / Therapy</option>
                <option value="Family">🏡 Approved Family Visit</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Approved Schedule / Days</label>
              <input type="text" id="newLocScheduleInput" class="form-control" placeholder="e.g. Mon & Wed 6:00 PM">
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.875rem;">Address / Location in Davis County</label>
            <input type="text" id="newLocAddressInput" class="form-control" placeholder="Street address or city...">
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelAddLocation">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSubmitAddLocation">
            <span>💾</span> Authorize Destination
          </button>
        </div>
      </form>
  <!-- Modal 7: Manage Role & User Permissions (Executive Director Update) -->
  <div id="editPermissionsModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog" style="max-width: 620px;">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>⚙️</span> Manage Role Permissions Matrix
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;" id="editPermsSubtitle">
            Configuring access controls for <strong id="permTargetUserName">Executive Director</strong> (<span id="permTargetUserRole">Director</span>)
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseEditPermsModal" aria-label="Close modal">&times;</button>
      </div>

      <div class="portal-modal-body" style="max-height: 70vh; overflow-y: auto;">
        <!-- Mentor Policy Notice when editing mentor -->
        <div id="mentorConsentNotice" style="display: none; background: #fffbeb; border: 1px solid #fde68a; border-radius: var(--radius-md); padding: 10px 14px; margin-bottom: 14px; font-size: 0.8rem; color: #92400e;">
          🔒 <strong>Mentor Consent Policy:</strong> This user has the Mentor role. By program rule, mentors can only view data that both the student and case manager have agreed to share.
        </div>

        <div style="margin-bottom: 16px;">
          <h4 style="margin: 0 0 10px; font-size: 0.92rem; color: var(--color-primary);">Student List & Portal Category Permissions (Executive Director Update)</h4>
          <p style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 14px;">
            Enforcing identical categories as the participant portal. Selectable by students & case managers, subject to Director approval.
          </p>

          <!-- Category 1: Curriculum & Discipleship Studies -->
          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">📚 Curriculum & Discipleship Studies (GSNL)</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Access to Teen Challenge 5-studies, lesson progress, memory verses, and graduation certificates.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="permToggleCurriculum" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <!-- Category 2: Educational Coursework & Life Skills -->
          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">📋 Educational Coursework & Life Skills</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Self-service course enrollment, life-skills modules, due date tracking, and bulk assignment.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="permToggleCoursework" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <!-- Category 3: Employment Tracking -->
          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">💼 Employment Tracking & Verified Job Search</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Indeed, LinkedIn, Utah DWS quick links, and curfew-compliant job application logger.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="permToggleEmployment" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <!-- Category 4: Financial Budgeting & Direct Deposit -->
          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">💰 Financial Budgeting & Direct Deposit Income</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Custodial income management, Chime second-chance debit card, court restitution, and Excel CSV export.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="permToggleBudget" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <!-- Category 5: Reflection & Journaling -->
          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">✍️ Reflection & Journaling (Harm Safety Queries)</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Daily reflections, directed prompts, course digest summaries, and distress keyword monitor.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="permToggleJournal" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <!-- Category 6: Location & Curfew GPS Alerts -->
          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">📍 Location & Curfew GPS Alerts</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Continuous map radar, Kaysville safe zones, frequented destinations, and phase-based tapering.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="permToggleGPS" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <!-- Category 7: Urinalysis (UA) Drug Screening & Clinical Records -->
          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">🧪 Urinalysis (UA) Drug Screening & Clinical Records</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Random UA lab toxicology panel results, hospital clinical records, and 2-way doctor communications.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="permToggleUA" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <!-- Category 8: Family & Support Network -->
          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: var(--color-primary);">👨‍👩‍👦 Family & Support Network Records</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Approved family contacts, birthdays, visitation schedules, counseling calls, and appointments.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="permToggleFamily" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <!-- Category 9: Mentor Mutual Consent Policy -->
          <div class="permission-toggle-item" style="border-left: 3px solid #f59e0b;">
            <div>
              <div style="font-weight: 700; font-size: 0.875rem; color: #92400e;">🔒 Restrict to Mutual Student & Case Manager Consent</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Enforce Executive Director rule: user only sees data explicitly consented by both student & case manager.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="permToggleConsent">
              <span class="switch-slider"></span>
            </label>
          </div>
        </div>
      </div>

      <div class="portal-modal-footer">
        <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelEditPerms">Cancel</button>
        <button type="button" class="btn btn-sm btn-accent" id="btnSaveUserPermissions">
          <span>💾</span> Save Permission Settings
        </button>
      </div>
    </div>
  </div>

  <!-- Modal 8: Create New User Profile (Executive Director Update) -->
  <div id="createUserModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog" style="max-width: 580px;">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>👤</span> Create New User Profile & Assign Permissions
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
            Add employee, student resident, clinician, probation officer, or volunteer profile.
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseCreateUserModal" aria-label="Close modal">&times;</button>
      </div>

      <form id="createUserForm">
        <div class="portal-modal-body">
          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Full Name <span style="color: #dc2626;">*</span></label>
              <input type="text" id="newUserNameInput" class="form-control" placeholder="e.g. Jason Ward" required>
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Username / Handle <span style="color: #dc2626;">*</span></label>
              <input type="text" id="newUserHandleInput" class="form-control" placeholder="e.g. jward" required>
            </div>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Email Address <span style="color: #dc2626;">*</span></label>
              <input type="email" id="newUserEmailInput" class="form-control" placeholder="user@cleanpathways.org" required>
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Profile Role Type <span style="color: #dc2626;">*</span></label>
              <select id="newUserRoleSelect" class="form-control" required>
                <option value="Student">Student (Resident)</option>
                <option value="Director">Director / Executive Staff</option>
                <option value="Clinician">Community Support Partner</option>
                <option value="Probation">Probation Department Officer</option>
                <option value="Mentor">Mentor / Volunteer Partner</option>
              </select>
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Organization / Department Reference</label>
            <input type="text" id="newUserOrgInput" class="form-control" placeholder="e.g. Clean Pathways Kaysville / Davis County Adult Probation">
          </div>

          <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 12px 14px; margin-bottom: 10px;">
            <label class="form-label" style="font-weight: 700; font-size: 0.8125rem; color: var(--color-primary); margin-bottom: 6px;">Initial Assigned Permissions</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 0.8rem;">
              <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                <input type="checkbox" id="checkNewPermUA" checked> Random UA Drug Screen
              </label>
              <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                <input type="checkbox" id="checkNewPermGPS" checked> GPS & Curfew Radar
              </label>
              <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                <input type="checkbox" id="checkNewPermCourse" checked> Coursework Access
              </label>
              <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                <input type="checkbox" id="checkNewPermApprove"> Approve Profile Edits
              </label>
            </div>
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelCreateUser">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSubmitCreateUser">
            <span>💾</span> Create User Profile
          </button>
        </div>
      </form>
    </div>
  </div>

  

  <!-- Modal 9: Add New Course Module (Executive Director Update) -->
  <div id="addCourseModuleModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>📖</span> Add New Coursework Module
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
            Self-service curriculum addition for Group or Personal Studies facilitators.
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseAddCourseModal" aria-label="Close modal">&times;</button>
      </div>

      <form id="addCourseModuleForm">
        <div class="portal-modal-body">
          <div class="form-group" style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Course Title <span style="color: #dc2626;">*</span></label>
            <input type="text" id="newCourseTitleInput" class="form-control" placeholder="e.g. Study 6: Biblical Discipleship in Recovery" required>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Track / Category</label>
              <select id="newCourseTrackSelect" class="form-control">
                <option value="GSNL Curriculum">GSNL Discipleship Curriculum</option>
                <option value="Life-Skills">Life-Skills & Behavior</option>
                <option value="Financial">Financial Stewardship</option>
                <option value="Relapse Prevention">Relapse Prevention</option>
              </select>
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Number of Lessons</label>
              <input type="number" id="newCourseLessonsInput" class="form-control" value="10" min="1" max="50">
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Course Description</label>
            <textarea id="newCourseDescInput" class="form-control" rows="2" placeholder="Brief summary of study curriculum..."></textarea>
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelAddCourse">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSubmitAddCourse">
            <span>💾</span> Add to Curriculum Library
          </button>
        </div>
      </form>
    </div>
  </div>

  

  <!-- Modal 10: Student & Case Manager Category Permission Selection (Executive Director Update) -->
  <div id="categoryRequestModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog" style="max-width: 600px;">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>📋</span> Select Category Permissions (Subject to Director Approval)
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
            Selectable by students & case managers. Approved by Director Executive Director.
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseCategoryRequestModal" aria-label="Close modal">&times;</button>
      </div>

      <form id="categoryRequestForm">
        <div class="portal-modal-body" style="max-height: 65vh; overflow-y: auto;">
          <div style="background: #eef2ff; border: 1px solid #c7d2fe; border-radius: var(--radius-md); padding: 12px 16px; margin-bottom: 16px; font-size: 0.8125rem; color: #3730a3;">
            ℹ️ <strong>Director Approval Policy:</strong> As requested by Director Executive Director, students and case managers can select which categories are active for their profile. Any changes remain in <em>Pending Approval</em> status until reviewed and authorized by the Director.
          </div>

          <div style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Requesting For Resident / Profile:</label>
            <select id="reqTargetResidentSelect" class="form-control" style="font-weight: 600;">
              <option value="John David (Phase 2)">John David (Phase 2 Resident)</option>
              <option value="Marcus Vance (Phase 1)">Marcus Vance (Phase 1 Intake)</option>
              <option value="Jason Ward (Phase 1)">Jason Ward (Phase 1 Resident)</option>
            </select>
          </div>

          <div style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Submitted By (Role):</label>
            <select id="reqSubmitterRoleSelect" class="form-control" style="font-weight: 600;">
              <option value="Case Manager (Sarah Jenkins, LCSW)">Case Manager (Sarah Jenkins, LCSW)</option>
              <option value="Student Resident (Self-Service)">Student Resident (Self-Service Request)</option>
            </select>
          </div>

          <h4 style="margin: 16px 0 10px; font-size: 0.92rem; color: var(--color-primary);">Select Portal Categories:</h4>

          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">📚 Curriculum & Discipleship Studies (GSNL)</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Enrollment in Teen Challenge 5-studies.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="reqCatCurriculum" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">📋 Educational Coursework & Life Skills</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Life-skills modules and assignments.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="reqCatCoursework" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">💼 Employment Tracking & Quick Links</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Job search logging and employer coordination.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="reqCatEmployment" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">💰 Financial Budgeting & Direct Deposit Income</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Custodial income management & Chime card.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="reqCatBudget" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">✍️ Reflection & Journaling</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Spiritual reflections & course summaries.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="reqCatJournal" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">📍 Location & Curfew GPS Alerts</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Geofence safe zone & check-in compliance.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="reqCatGPS" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">🧪 Urinalysis (UA) Drug Screening & Clinical Records</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Lab toxicology & 2-way clinical communication.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="reqCatUA" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <div class="permission-toggle-item">
            <div>
              <div style="font-weight: 700; font-size: 0.85rem; color: var(--color-primary);">👨‍👩‍👦 Family & Support Network Records</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Approved family contacts, birthdays & visits.</div>
            </div>
            <label class="switch-toggle">
              <input type="checkbox" id="reqCatFamily" checked>
              <span class="switch-slider"></span>
            </label>
          </div>

          <div class="form-group" style="margin-top: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Reason for Request / Note to Director Executive Director:</label>
            <textarea id="reqCatNotes" class="form-control" rows="2" placeholder="e.g. Student transitioning to Phase 2; requesting addition of Employment Tracking & Direct Deposit module."></textarea>
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelCategoryRequest">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSubmitCategoryRequest">
            <span>📤</span> Submit for Director Approval
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal 11: Add Family / Support Member (Executive Director Update) -->
  <div id="addFamilySupportModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog" style="max-width: 620px;">
      <div class="portal-modal-header">
        <div>
          <h3 style="margin: 0; font-size: 1.2rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
            <span>👨‍👩‍👦</span> Add Family & Support Contact to Participant Record
          </h3>
          <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 3px 0 0;">
            Record family members, mentors, sponsors, visitation schedules, and appointments.
          </p>
        </div>
        <button type="button" class="portal-modal-close" id="btnCloseAddSupportModal" aria-label="Close modal">&times;</button>
      </div>

      <form id="addFamilySupportForm">
        <div class="portal-modal-body" style="max-height: 70vh; overflow-y: auto;">
          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">First Name <span style="color: #dc2626;">*</span></label>
              <input type="text" id="supportFirstNameInput" class="form-control" placeholder="e.g. Mary" required>
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Last Name <span style="color: #dc2626;">*</span></label>
              <input type="text" id="supportLastNameInput" class="form-control" placeholder="e.g. David" required>
            </div>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Relationship / Role <span style="color: #dc2626;">*</span></label>
              <select id="supportRoleSelect" class="form-control" style="font-weight: 600;">
                <option value="Mother">Mother</option>
                <option value="Father">Father</option>
                <option value="Spouse / Partner">Spouse / Partner</option>
                <option value="Brother / Sister">Brother / Sister</option>
                <option value="Adult Child">Adult Child</option>
                <option value="Sponsor (12-Step)">Sponsor (12-Step / Celebrate Recovery)</option>
                <option value="Volunteer Mentor">Volunteer Mentor</option>
                <option value="Clinical Counselor">Clinical Counselor</option>
                <option value="Probation Liaison">Probation Liaison</option>
                <option value="Family Friend / Pastor">Family Friend / Pastor</option>
              </select>
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Birthday</label>
              <input type="date" id="supportDobInput" class="form-control" value="1975-06-15">
            </div>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Phone / Contact Number</label>
              <input type="tel" id="supportPhoneInput" class="form-control" placeholder="e.g. (801) 555-0142">
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Approved Visitation Schedule</label>
              <input type="text" id="supportScheduleInput" class="form-control" placeholder="e.g. Sundays 1:00 PM – 4:00 PM">
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Notes & Support Message</label>
            <textarea id="supportNotesInput" class="form-control" rows="2" placeholder="e.g. Positive emotional support; attends Clean Pathways family night..."></textarea>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Upcoming Appointment Date</label>
              <input type="datetime-local" id="supportNextApptInput" class="form-control">
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Appointment Purpose / Location</label>
              <input type="text" id="supportNextApptPurposeInput" class="form-control" placeholder="e.g. In-Person Visitation (Clean Pathways Lounge)">
            </div>
          </div>

          <div style="background: #f0fdf4; border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.78rem; color: #166534;">
            ✓ All family contacts undergo background verification and curfew/visitation compliance check by Director Executive Director.
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelAddSupport">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSubmitAddSupport">
            <span>💾</span> Save to Participant Record
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal 12: Add Payee / Vendor (16 Nov Document Priority 4) -->
  <div id="newVendorModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog" style="max-width: 580px;">
      <div class="portal-modal-header">
        <h4 style="margin: 0; font-size: 1.15rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
          <span>🏢</span> Add Authorized Payee / Vendor
        </h4>
        <button type="button" class="portal-modal-close" id="btnCloseNewVendorModal">&times;</button>
      </div>

      <form id="newVendorForm">
        <div class="portal-modal-body" style="max-height: 70vh; overflow-y: auto;">
          <div class="form-group" style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Vendor / Payee Legal Name <span style="color: #dc2626;">*</span></label>
            <input type="text" id="vendorNameInput" class="form-control" placeholder="e.g. Kaysville City Utilities" required>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Category / Expense Type <span style="color: #dc2626;">*</span></label>
              <select id="vendorCategorySelect" class="form-control" style="font-weight: 600;">
                <option value="Facility Operations & Utilities">Facility Operations & Utilities</option>
                <option value="Food & Resident Nutrition">Food & Resident Nutrition</option>
                <option value="Clinical & Urinalysis Screening">Clinical & Urinalysis Screening</option>
                <option value="Vehicle & Fleet Maintenance">Vehicle & Fleet Maintenance</option>
                <option value="Curriculum & Education">Curriculum & Education</option>
                <option value="Professional & Legal Services">Professional & Legal Services</option>
              </select>
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Tax ID / EIN or Status</label>
              <input type="text" id="vendorEinInput" class="form-control" placeholder="e.g. EIN: 87-4491028 (W-9 on file)">
            </div>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Disbursement Account</label>
              <select id="vendorAccountSelect" class="form-control">
                <option value="U.S. Bank Operating Checking (...4190)">U.S. Bank Operating Checking (...4190)</option>
                <option value="U.S. Bank Custodial Escrow (...8492)">U.S. Bank Custodial Escrow (...8492)</option>
                <option value="U.S. Bank Payroll & Tax (...9912)">U.S. Bank Payroll & Tax (...9912)</option>
              </select>
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Payment Terms</label>
              <select id="vendorTermsSelect" class="form-control">
                <option value="Net 30 ACH Auto-Pay">Net 30 ACH Auto-Pay</option>
                <option value="Net 15 ACH">Net 15 ACH</option>
                <option value="Direct Debit">Direct Debit</option>
                <option value="Paper Check via Mail">Paper Check via Mail</option>
              </select>
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Estimated Monthly / Per Occurrence Spend</label>
            <input type="text" id="vendorSpendInput" class="form-control" placeholder="e.g. $850.00 / month">
          </div>

          <div style="background: #f0fdf4; border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.78rem; color: #166534;">
            ✓ All commercial payees are vetted under Clean Pathways 501(c)(3) financial compliance and subject to Board Treasurer audit.
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelNewVendor">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSubmitNewVendor">
            <span>💾</span> Add Payee to Directory
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal 13: Submit Purchase Proposal (16 Nov Document Priority 4) -->
  <div id="purchaseProposalModal" class="portal-modal-backdrop">
    <div class="portal-modal-dialog" style="max-width: 600px;">
      <div class="portal-modal-header">
        <h4 style="margin: 0; font-size: 1.15rem; color: var(--color-primary); display: flex; align-items: center; gap: 8px;">
          <span>📝</span> Submit Purchase Proposal / Capital Request
        </h4>
        <button type="button" class="portal-modal-close" id="btnClosePurchaseProposalModal">&times;</button>
      </div>

      <form id="purchaseProposalForm">
        <div class="portal-modal-body" style="max-height: 70vh; overflow-y: auto;">
          <div class="form-group" style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Proposal Item / Purpose <span style="color: #dc2626;">*</span></label>
            <input type="text" id="proposalTitleInput" class="form-control" placeholder="e.g. Commercial Kitchen Freezer Replacement" required>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Requested Amount ($) <span style="color: #dc2626;">*</span></label>
              <input type="number" id="proposalAmountInput" class="form-control" placeholder="e.g. 1850.00" step="0.01" required>
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Target Funding Source <span style="color: #dc2626;">*</span></label>
              <select id="proposalFundingSourceSelect" class="form-control" style="font-weight: 600;">
                <option value="U.S. Bank Operating Checking">U.S. Bank Operating Checking</option>
                <option value="Davis County ARPA Recovery Grant">Davis County ARPA Recovery Grant</option>
                <option value="Private Philanthropic Donation">Private Philanthropic Donation</option>
                <option value="Restricted Escrow">Restricted Escrow</option>
              </select>
            </div>
          </div>

          <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Vendor / Supplier</label>
              <input type="text" id="proposalVendorInput" class="form-control" placeholder="e.g. Standard Restaurant Supply">
            </div>
            <div class="form-group" style="margin: 0;">
              <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Urgency Level</label>
              <select id="proposalUrgencySelect" class="form-control">
                <option value="Urgent - Safety / Compliance">Urgent - Safety / Compliance</option>
                <option value="Standard - Q4 / Q1 Cycle" selected>Standard - Q4 / Q1 Cycle</option>
                <option value="Capital Improvement Project">Capital Improvement Project</option>
              </select>
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 14px;">
            <label class="form-label" style="font-weight: 600; font-size: 0.85rem;">Proposal Description & Board Justification <span style="color: #dc2626;">*</span></label>
            <textarea id="proposalJustificationInput" class="form-control" rows="3" placeholder="Provide justification for Executive Director Executive Director and Board of Directors review..." required></textarea>
          </div>

          <div style="background: #eff6ff; border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.78rem; color: #1e40af;">
            ℹ️ Proposals over $1,000.00 require formal Board Resolution approval per Clean Pathways Bylaws Article IV.
          </div>
        </div>

        <div class="portal-modal-footer">
          <button type="button" class="btn btn-sm btn-outline-blue" id="btnCancelPurchaseProposal">Cancel</button>
          <button type="submit" class="btn btn-sm btn-accent" id="btnSubmitProposal">
            <span>🚀</span> Submit for Board Review
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Portal Secure Footer -->
  <footer style="margin-top: 40px; padding: 24px 0; border-top: 1px solid var(--border-color); text-align: center; font-size: 0.8125rem; color: var(--text-muted);">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
      <div>Clean Pathways Recovery Portal • Confidential Administrative Platform</div>
      <div>
        <a href="{{ route('privacy') }}" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">Privacy Policy</a> | 
        <a href="{{ route('terms') }}" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">Terms of Use</a> | 
        <a href="{{ route('contact') }}" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">Confidential Support</a>
      </div>
    </div>
  </footer>
  </main>

  <!-- Quick Escape Floating Button -->
@endsection

@push('scripts')
  <script src="{{ asset('assets/js/dashboard.js') }}"></script>
  <script>
    document.getElementById('portalLogoutForm')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const form = e.target;
      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: new FormData(form),
          credentials: 'same-origin',
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          window.notify?.error(data.message || 'Unable to sign out.');
          return;
        }
        window.notify?.success(data.message || 'Signed out.');
        window.location.href = data.redirect || '/login';
      } catch (_) {
        window.notify?.error('Network error during sign out.');
      }
    });
  </script>
@endpush
