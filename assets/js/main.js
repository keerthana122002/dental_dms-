document.addEventListener("DOMContentLoaded", function () {

  const roleButtons = document.querySelectorAll(".role-btn");
  const roleInput = document.getElementById("roleInput");
  const departmentBox = document.getElementById("departmentBox");
  const criteriaBox = document.getElementById("criteriaBox");

  roleButtons.forEach(btn => {
    btn.addEventListener("click", function () {

      // remove active from all
      roleButtons.forEach(b => b.classList.remove("active"));

      // add active to clicked
      this.classList.add("active");

      const role = this.getAttribute("data-role");
      roleInput.value = role;   // 🔥 THIS IS IMPORTANT

      // hide both sections first
      departmentBox.style.display = "none";
      criteriaBox.style.display = "none";

      if (role === "department_admin") {
        departmentBox.style.display = "block";
      }

      if (role === "criteria") {
        criteriaBox.style.display = "block";
      }

    });
  });

});
function beforeSubmit() {

  const roleInput = document.getElementById("roleInput");
  if (!roleInput) return true;

  const role = roleInput.value;

  // department validation
  if (role === "department_admin") {

      const deptSelect = document.getElementById("departmentSelect");

      if (!deptSelect || deptSelect.value === "") {
          alert("Please select department");
          return false;
      }
  }

  // criteria validation
  if (role === "criteria") {

      const criteriaSelect = document.getElementById("criteriaSelect");

      if (!criteriaSelect || criteriaSelect.value === "") {
          alert("Please select criteria");
          return false;
      }
  }

  return true;
}

