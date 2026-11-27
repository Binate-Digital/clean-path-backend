/**
 * Clean Pathways — Application Filtering System
 * Requirement 3B: Filters user type (Student, Volunteer, Prospective Employee)
 * Becomes starting point for Clean Pathways profile.
 */

document.addEventListener('DOMContentLoaded', () => {
  const roleCards = document.querySelectorAll('.role-card');
  const roleInput = document.getElementById('selectedRoleInput');
  const studentFields = document.getElementById('studentSpecificFields');
  const volunteerFields = document.getElementById('volunteerSpecificFields');
  const employeeFields = document.getElementById('employeeSpecificFields');
  const boardFields = document.getElementById('boardSpecificFields');
  const roleCardBoard = document.getElementById('roleCardBoard');
  const appForm = document.getElementById('cleanPathwaysAppForm');

  const isBoardRecruiting = localStorage.getItem('cp_board_recruiting') !== 'closed';
  if (roleCardBoard) {
    roleCardBoard.style.display = isBoardRecruiting ? 'block' : 'none';
  }

  const isActivelyHiring = localStorage.getItem('cp_hiring_status') === 'actively_hiring';
  const roleTitleEmployee = document.getElementById('roleTitleEmployee');
  const roleDescEmployee = document.getElementById('roleDescEmployee');
  if (roleTitleEmployee && roleDescEmployee) {
    if (isActivelyHiring) {
      roleTitleEmployee.textContent = "Employment (We're Hiring)";
      roleDescEmployee.textContent = "Apply for current active openings.";
    } else {
      roleTitleEmployee.textContent = "Prospective Staff";
      roleDescEmployee.textContent = "Growing our capacity: submit future interest.";
    }
  }

  const urlParams = new URLSearchParams(window.location.search);
  let requestedRole = urlParams.get('intent') || 'student';
  if (requestedRole === 'board' && !isBoardRecruiting) {
    requestedRole = 'student';
  }

  selectRole(requestedRole);

  roleCards.forEach(card => {
    card.addEventListener('click', () => {
      const role = card.getAttribute('data-role');
      selectRole(role);
    });
  });

  function selectRole(role) {
    roleCards.forEach(c => c.classList.remove('active'));
    const targetCard = document.querySelector(`.role-card[data-role="${role}"]`);
    if (targetCard) targetCard.classList.add('active');

    if (roleInput) roleInput.value = role;

    if (studentFields) studentFields.style.display = role === 'student' ? 'block' : 'none';
    if (volunteerFields) volunteerFields.style.display = role === 'volunteer' ? 'block' : 'none';
    if (employeeFields) employeeFields.style.display = role === 'employee' ? 'block' : 'none';
    if (boardFields) boardFields.style.display = role === 'board' ? 'block' : 'none';

    const formHeading = document.getElementById('dynamicFormHeading');
    if (formHeading) {
      if (role === 'student') formHeading.textContent = "Men's Residential Discipleship Application";
      else if (role === 'volunteer') formHeading.textContent = "Volunteer & Mentorship Interest Application";
      else if (role === 'board') formHeading.textContent = "Board of Directors Governance Application";
      else {
        formHeading.textContent = isActivelyHiring
          ? "Employment Application (Active Openings)"
          : "Growing Our Capacity — Future Employment Expression of Interest";
      }
    }
  }

  function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  }

  if (appForm) {
    appForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const submitBtn = appForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Submitting Application...';

      try {
        const response = await fetch(appForm.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken(),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: new FormData(appForm),
        });

        if (!response.ok) {
          const data = await response.json().catch(() => ({}));
          const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Unable to submit application.');
          alert(firstError);
          return;
        }

        const alertBox = document.getElementById('applicationSuccessAlert');
        if (alertBox) {
          alertBox.style.display = 'block';
          alertBox.scrollIntoView({ behavior: 'smooth' });
        }
        appForm.reset();
        selectRole(requestedRole);
      } catch (err) {
        alert('Network error. Please try again.');
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      }
    });
  }
});
