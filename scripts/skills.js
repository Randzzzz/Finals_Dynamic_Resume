// default editable flag (pages will override before loading this script)
window.SKILLS_EDITABLE = window.SKILLS_EDITABLE ?? false;

const apiPost = async (action, body = {}) => {
  body.action = action;
  try {
    const res = await fetch("core/api.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body),
      credentials: "same-origin",
    });
    return await res.json();
  } catch (err) {
    console.error("API error", err);
    return { success: false, message: "Network error" };
  }
};

const loadTechnical = async () => {
  const r = await apiPost("get_technical_skills");
  if (!r.success) return;
  const container = document.getElementById("technicalSkills");
  container.innerHTML = "";
  r.data.forEach((item) => {
    const li = document.createElement("li");
    li.className = "flex justify-between items-center";
    const span = document.createElement("span");
    span.textContent = item.description;
    li.appendChild(span);
    if (window.SKILLS_EDITABLE) {
      const ctrl = document.createElement("span");
      ctrl.innerHTML = `<button data-id="${item.id}" class="edit-tech text-sm text-blue-600 mr-2">Edit</button><button data-id="${item.id}" class="delete-tech text-sm text-red-600">Delete</button>`;
      li.appendChild(ctrl);
    }
    container.appendChild(li);
  });
};

const loadSoft = async () => {
  const r = await apiPost("get_soft_skills");
  if (!r.success) return;
  const container = document.getElementById("softSkills");
  container.innerHTML = "";
  r.data.forEach((item) => {
    const li = document.createElement("li");
    li.className = "flex justify-between items-center";
    const span = document.createElement("span");
    span.textContent = item.description;
    li.appendChild(span);
    if (window.SKILLS_EDITABLE) {
      const ctrl = document.createElement("span");
      ctrl.innerHTML = `<button data-id="${item.id}" class="edit-soft text-sm text-blue-600 mr-2">Edit</button><button data-id="${item.id}" class="delete-soft text-sm text-red-600">Delete</button>`;
      li.appendChild(ctrl);
    }
    container.appendChild(li);
  });
};

const loadLanguages = async () => {
  const r = await apiPost("get_languages");
  if (!r.success) return;
  const container = document.getElementById("languagesList");
  container.innerHTML = "";
  r.data.forEach((item) => {
    const li = document.createElement("li");
    li.className = "flex justify-between items-center";
    const span = document.createElement("span");
    span.textContent = item.description;
    li.appendChild(span);
    if (window.SKILLS_EDITABLE) {
      const ctrl = document.createElement("span");
      ctrl.innerHTML = `<button data-id="${item.id}" class="edit-lang text-sm text-blue-600 mr-2">Edit</button><button data-id="${item.id}" class="delete-lang text-sm text-red-600">Delete</button>`;
      li.appendChild(ctrl);
    }
    container.appendChild(li);
  });
};

const loadCertifications = async () => {
  const r = await apiPost("get_certifications");
  if (!r.success) return;
  const container = document.getElementById("certificationsList");
  container.innerHTML = "";
  r.data.forEach((item) => {
    const li = document.createElement("li");
    li.className = "flex justify-between items-center";
    const span = document.createElement("span");
    span.textContent = item.description;
    li.appendChild(span);
    if (window.SKILLS_EDITABLE) {
      const ctrl = document.createElement("span");
      ctrl.innerHTML = `<button data-id="${item.id}" class="edit-cert text-sm text-blue-600 mr-2">Edit</button><button data-id="${item.id}" class="delete-cert text-sm text-red-600">Delete</button>`;
      li.appendChild(ctrl);
    }
    container.appendChild(li);
  });
};

const loadAllSkills = async () => {
  await Promise.all([
    loadTechnical(),
    loadSoft(),
    loadLanguages(),
    loadCertifications(),
  ]);
  if (window.SKILLS_EDITABLE) attachDelegation();
};

// Attach event delegation for edit/delete buttons
const attachDelegation = () => {
  // Technical
  document.querySelectorAll(".edit-tech").forEach((btn) => {
    btn.onclick = async (e) => {
      const id = e.target.dataset.id;
      const current = e.target.closest("li").querySelector("span").textContent;
      const { value: desc } = await Swal.fire({
        title: "Edit Technical Skill",
        input: "text",
        inputValue: current,
        showCancelButton: true,
      });
      if (desc) {
        const r = await apiPost("update_technical_skill", {
          id,
          description: desc,
        });
        if (r.success) {
          await showSuccess(r.message || "Saved");
          await loadAllSkills(); // Reload data instead of full page
        } else showError(r.message || "Error");
      }
    };
  });

  document.querySelectorAll(".delete-tech").forEach((btn) => {
    btn.onclick = async (e) => {
      const id = e.target.dataset.id;
      const confirm = await Swal.fire({
        title: "Delete?",
        text: "Delete this technical skill?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Delete",
      });
      if (confirm.isConfirmed) {
        const r = await apiPost("delete_technical_skill", { id });
        if (r.success) {
          await showSuccess(r.message || "Deleted");
          await loadAllSkills(); // Reload data instead of full page
        } else showError(r.message || "Error");
      }
    };
  });

  // Soft
  document.querySelectorAll(".edit-soft").forEach((btn) => {
    btn.onclick = async (e) => {
      const id = e.target.dataset.id;
      const current = e.target.closest("li").querySelector("span").textContent;
      const { value: desc } = await Swal.fire({
        title: "Edit Soft Skill",
        input: "text",
        inputValue: current,
        showCancelButton: true,
      });
      if (desc) {
        const r = await apiPost("update_soft_skill", { id, description: desc });
        if (r.success) {
          await showSuccess(r.message || "Saved");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    };
  });

  document.querySelectorAll(".delete-soft").forEach((btn) => {
    btn.onclick = async (e) => {
      const id = e.target.dataset.id;
      const confirm = await Swal.fire({
        title: "Delete?",
        text: "Delete this soft skill?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Delete",
      });
      if (confirm.isConfirmed) {
        const r = await apiPost("delete_soft_skill", { id });
        if (r.success) {
          await showSuccess(r.message || "Deleted");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    };
  });

  // Languages
  document.querySelectorAll(".edit-lang").forEach((btn) => {
    btn.onclick = async (e) => {
      const id = e.target.dataset.id;
      const current = e.target.closest("li").querySelector("span").textContent;
      const { value: desc } = await Swal.fire({
        title: "Edit Language",
        input: "text",
        inputValue: current,
        showCancelButton: true,
      });
      if (desc) {
        const r = await apiPost("update_language", { id, description: desc });
        if (r.success) {
          await showSuccess(r.message || "Saved");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    };
  });

  document.querySelectorAll(".delete-lang").forEach((btn) => {
    btn.onclick = async (e) => {
      const id = e.target.dataset.id;
      const confirm = await Swal.fire({
        title: "Delete?",
        text: "Delete this language?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Delete",
      });
      if (confirm.isConfirmed) {
        const r = await apiPost("delete_language", { id });
        if (r.success) {
          await showSuccess(r.message || "Deleted");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    };
  });

  // Certifications
  document.querySelectorAll(".edit-cert").forEach((btn) => {
    btn.onclick = async (e) => {
      const id = e.target.dataset.id;
      const current = e.target.closest("li").querySelector("span").textContent;
      const { value: desc } = await Swal.fire({
        title: "Edit Certification",
        input: "text",
        inputValue: current,
        showCancelButton: true,
      });
      if (desc) {
        const r = await apiPost("update_certification", {
          id,
          description: desc,
        });
        if (r.success) {
          await showSuccess(r.message || "Saved");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    };
  });

  document.querySelectorAll(".delete-cert").forEach((btn) => {
    btn.onclick = async (e) => {
      const id = e.target.dataset.id;
      const confirm = await Swal.fire({
        title: "Delete?",
        text: "Delete this certification?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Delete",
      });
      if (confirm.isConfirmed) {
        const r = await apiPost("delete_certification", { id });
        if (r.success) {
          await showSuccess(r.message || "Deleted");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    };
  });
};

// Add button listeners
document.addEventListener("DOMContentLoaded", () => {
  const addTech = document.getElementById("addTechnical");
  if (addTech)
    addTech.addEventListener("click", async () => {
      const { value: desc } = await Swal.fire({
        title: "Add Technical Skill",
        input: "text",
        inputPlaceholder: "e.g. React, Node.js",
        showCancelButton: true,
      });
      if (desc) {
        const r = await apiPost("create_technical_skill", {
          description: desc,
        });
        if (r.success) {
          await showSuccess(r.message || "Added");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    });

  const addSoft = document.getElementById("addSoft");
  if (addSoft)
    addSoft.addEventListener("click", async () => {
      const { value: desc } = await Swal.fire({
        title: "Add Soft Skill",
        input: "text",
        inputPlaceholder: "e.g. Communication",
        showCancelButton: true,
      });
      if (desc) {
        const r = await apiPost("create_soft_skill", { description: desc });
        if (r.success) {
          await showSuccess(r.message || "Added");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    });

  const addLang = document.getElementById("addLanguage");
  if (addLang)
    addLang.addEventListener("click", async () => {
      const { value: desc } = await Swal.fire({
        title: "Add Language",
        input: "text",
        inputPlaceholder: "e.g. English",
        showCancelButton: true,
      });
      if (desc) {
        const r = await apiPost("create_language", { description: desc });
        if (r.success) {
          await showSuccess(r.message || "Added");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    });

  const addCert = document.getElementById("addCertification");
  if (addCert)
    addCert.addEventListener("click", async () => {
      const { value: desc } = await Swal.fire({
        title: "Add Certification",
        input: "text",
        inputPlaceholder: "e.g. AWS Certified Developer",
        showCancelButton: true,
      });
      if (desc) {
        const r = await apiPost("create_certification", { description: desc });
        if (r.success) {
          await showSuccess(r.message || "Added");
          await loadAllSkills();
        } else showError(r.message || "Error");
      }
    });

  loadAllSkills();
});

function showSuccess(msg) {
  return new Promise((resolve) => {
    Swal.fire({
      icon: "success",
      title: msg,
      timer: 1200,
      showConfirmButton: false,
    }).then(resolve);
  });
}

function showError(msg) {
  if (window.showError) return window.showError(msg);
  Swal.fire({ icon: "error", title: msg });
}
