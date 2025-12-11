document.addEventListener("DOMContentLoaded", () => {
  const gridEdit = document.getElementById("projectsGrid");
  const gridView = document.getElementById("projectsGridView");
  const isEditMode = !!gridEdit;
  const grid = gridEdit || gridView;

  if (!grid) return;

  async function loadProjects() {
    try {
      const res = await fetch("core/api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "get_projects" }),
      });
      const json = await res.json();
      if (!json.success) {
        console.error("Failed loading projects", json);
        return;
      }
      renderProjects(json.data || []);
    } catch (err) {
      console.error("Error loading projects", err);
    }
  }

  function createCard(project) {
    const card = document.createElement("div");
    card.className =
      "bg-white rounded-lg shadow-sm border border-secondary/20 overflow-hidden hover:shadow-md transition";

    const img = document.createElement("img");
    img.className = "w-full h-48 object-cover";
    img.src = project.image_url || "images/placeholder.png";
    card.appendChild(img);

    const body = document.createElement("div");
    body.className = "p-5 space-y-3";

    const title = document.createElement("p");
    title.className = "font-semibold text-lg font-poppins";
    title.textContent = project.title || "Untitled";
    body.appendChild(title);

    const desc = document.createElement("p");
    desc.className = "text-sm opacity-70";
    desc.textContent = project.description || "";
    body.appendChild(desc);

    const controls = document.createElement("div");

    if (isEditMode) {
      controls.className = "flex gap-2";

      const view = document.createElement("a");
      view.className =
        "inline-block px-4 py-2 border border-secondary text-secondary rounded-md text-sm hover:bg-secondary hover:text-white transition";
      view.href = project.link || "#";
      view.textContent = "View";
      view.target = "_blank";
      controls.appendChild(view);

      const editBtn = document.createElement("button");
      editBtn.className =
        "inline-block px-4 py-2 border bg-main text-white rounded-md text-sm hover:opacity-90";
      editBtn.textContent = "Edit";
      editBtn.addEventListener("click", () => openProjectModal(project));
      controls.appendChild(editBtn);

      const delBtn = document.createElement("button");
      delBtn.className =
        "inline-block px-4 py-2 border bg-red-500 text-white rounded-md text-sm hover:opacity-90";
      delBtn.textContent = "Delete";
      delBtn.addEventListener("click", () => deleteProject(project.project_id));
      controls.appendChild(delBtn);
    } else {
      // View mode
      controls.className = "flex gap-2";

      const view = document.createElement("a");
      view.className =
        "inline-block px-4 py-2 border border-secondary text-secondary rounded-md text-sm hover:bg-secondary hover:text-white transition";
      view.href = project.link || "#";
      view.textContent = "View";
      view.target = "_blank";
      controls.appendChild(view);
    }

    body.appendChild(controls);
    card.appendChild(body);
    return card;
  }

  function renderProjects(list) {
    grid.innerHTML = "";

    if (list.length === 0) {
      grid.innerHTML =
        '<p class="col-span-full text-center text-gray-500">No projects available.</p>';
      if (!isEditMode) return;
    }

    // render project cards
    list.forEach((p) => {
      const card = createCard(p);
      grid.appendChild(card);
    });

    if (isEditMode) {
      const addCard = document.createElement("div");
      addCard.className =
        "bg-white rounded-lg shadow-sm border border-secondary/20 overflow-hidden hover:shadow-md transition flex items-center justify-center text-4xl cursor-pointer text-secondary";
      addCard.style.height = "260px";
      addCard.innerHTML =
        '<div class="text-center">+<div class="text-sm mt-2">Add Project</div></div>';
      addCard.addEventListener("click", () => openProjectModal(null));
      grid.appendChild(addCard);
    }
  }

  function escapeHtml(str) {
    if (!str) return "";
    return String(str).replace(
      /[&<>"']/g,
      (s) =>
        ({
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          '"': "&quot;",
          "'": "&#39;",
        }[s])
    );
  }

  async function openProjectModal(project) {
    const p = project || {};
    const html = `
      <label class="block text-sm text-left">Title</label>
      <input id="swal-title" class="swal2-input" value="${escapeHtml(
        p.title || ""
      )}">
      <label class="block text-sm text-left">Description</label>
      <textarea id="swal-desc" class="swal2-textarea" rows="4">${escapeHtml(
        p.description || ""
      )}</textarea>
      <label class="block text-sm text-left">Project Link</label>
      <input id="swal-link" class="swal2-input" value="${escapeHtml(
        p.link || ""
      )}">
      <label class="block text-sm text-left">Image (choose file to upload)</label>
      <input id="swal-image-file" type="file" accept="image/*" class="swal2-file" />
      <input type="hidden" id="swal-existing-image" value="${escapeHtml(
        p.image_url || ""
      )}">
    `;

    const res = await Swal.fire({
      title: project ? "Edit Project" : "Add Project",
      html,
      width: "720px",
      focusConfirm: false,
      showCancelButton: true,
      showDenyButton: !!project,
      confirmButtonText: "Save",
      denyButtonText: "Delete",
      preConfirm: () => ({
        title: document.getElementById("swal-title").value.trim(),
        description: document.getElementById("swal-desc").value.trim(),
        link: document.getElementById("swal-link").value.trim(),
      }),
    });

    if (res.isConfirmed) {
      // collect values
      const values = res.value;
      const fileInput = document.getElementById("swal-image-file");
      const existing = document.getElementById("swal-existing-image").value;

      const form = new FormData();
      form.append("action", project ? "update_project" : "create_project");
      form.append("title", values.title || "");
      form.append("description", values.description || "");
      form.append("link", values.link || "");
      form.append("existing_image", existing || "");
      if (project) form.append("project_id", project.project_id);
      if (fileInput && fileInput.files && fileInput.files[0]) {
        form.append("image_file", fileInput.files[0]);
      }

      try {
        const r = await fetch("core/api.php", {
          method: "POST",
          body: form,
        });
        const j = await r.json();
        if (j.success) {
          Swal.close();
          await loadProjects();
          return;
        } else {
          if (typeof showError === "function") showError(j.message || "Failed");
        }
      } catch (err) {
        console.error(err);
        if (typeof showError === "function") showError("Server error");
      }
    }

    if (res.isDenied && project) {
      const confirm = await Swal.fire({
        title: "Delete project?",
        text: "This cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Delete",
      });
      if (confirm.isConfirmed) await deleteProject(project.project_id);
    }
  }

  async function deleteProject(id) {
    try {
      const r = await fetch("core/api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "delete_project", project_id: id }),
      });
      const j = await r.json();
      if (j.success) {
        Swal.close();
        await loadProjects();
        return;
      } else {
        if (typeof showError === "function")
          showError(j.message || "Failed to delete");
      }
    } catch (err) {
      console.error(err);
      if (typeof showError === "function") showError("Server error");
    }
  }

  loadProjects();
});
