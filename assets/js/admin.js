/**
 * PolyCampus Gibi Gubaye (ፖሊ ግቢ ጉባኤ)
 * Admin Management JavaScript
 * - Sidebar drawer toggle (Mobile/Tablet responsive)
 * - Sidebar accordion menu toggle
 * - Safe Delete Confirmations with modal dialog
 * - Form validation (Amharic error messaging & Ethiopian phone check)
 * - Live Data Table Search & Row Filtering
 * - Image Upload Preview handler
 */

(function () {
  "use strict";

  window.PolyCampus = window.PolyCampus || {};

  /* ==========================================================================
     1. ADMIN SIDEBAR & MOBILE DRAWER
     ========================================================================== */
  function initAdminSidebar() {
    const toggleBtns = document.querySelectorAll('[data-toggle="admin-sidebar"], .admin-toggle-btn, #admin-menu-btn');
    const sidebar = document.querySelector(".admin-sidebar, #admin-sidebar");
    let backdrop = document.querySelector(".admin-drawer-backdrop");

    if (!backdrop && sidebar) {
      backdrop = document.createElement("div");
      backdrop.className = "admin-drawer-backdrop";
      document.body.appendChild(backdrop);
    }

    function openSidebar() {
      if (sidebar) sidebar.classList.add("open");
      if (backdrop) backdrop.classList.add("open");
      document.body.style.overflow = "hidden";
    }

    function closeSidebar() {
      if (sidebar) sidebar.classList.remove("open");
      if (backdrop) backdrop.classList.remove("open");
      document.body.style.overflow = "";
    }

    toggleBtns.forEach((btn) => {
      btn.addEventListener("click", function (e) {
        e.stopPropagation();
        if (sidebar && sidebar.classList.contains("open")) {
          closeSidebar();
        } else {
          openSidebar();
        }
      });
    });

    if (backdrop) {
      backdrop.addEventListener("click", closeSidebar);
    }

    // Close when navigating on mobile
    if (sidebar) {
      const navLinks = sidebar.querySelectorAll("a");
      navLinks.forEach((link) => {
        link.addEventListener("click", () => {
          if (window.innerWidth < 1024) {
            closeSidebar();
          }
        });
      });
    }
  }

  /* ==========================================================================
     2. SIDEBAR SUBMENU ACCORDION
     ========================================================================== */
  function initSidebarAccordion() {
    const navGroups = document.querySelectorAll(".admin-nav-group, [data-admin-nav-group]");

    navGroups.forEach((group) => {
      const toggle = group.querySelector(".admin-nav-item, [data-group-toggle]");
      if (!toggle) return;

      toggle.addEventListener("click", function (e) {
        // Prevent default only if it has a submenu
        const sub = group.querySelector(".admin-nav-sub");
        if (sub) {
          e.preventDefault();
          group.classList.toggle("open");
        }
      });
    });
  }

  /* ==========================================================================
     3. DELETE CONFIRMATION DIALOG
     ========================================================================== */
  function initDeleteConfirmations() {
    document.addEventListener("click", function (e) {
      const deleteTrigger = e.target.closest('[data-confirm-delete], .btn-delete, [data-action="delete"]');
      if (!deleteTrigger) return;

      e.preventDefault();
      const itemName = deleteTrigger.getAttribute("data-item-name") || "ይህን መረጃ";
      const confirmMessage = deleteTrigger.getAttribute("data-confirm-message") || `“${itemName}” በእርግጥ መሰረዝ ይፈልጋሉ? ይህ እርምጃ ሊቀለበስ አይችልም።`;

      // Check if custom modal exists, else fallback to standard confirm
      const confirmModal = document.getElementById("delete-confirm-modal");
      if (confirmModal && typeof window.openModal === "function") {
        const modalText = confirmModal.querySelector(".confirm-message");
        if (modalText) modalText.textContent = confirmMessage;

        const confirmBtn = confirmModal.querySelector(".confirm-delete-btn");
        if (confirmBtn) {
          // Replace button clone to clean previous listeners
          const newBtn = confirmBtn.cloneNode(true);
          confirmBtn.parentNode.replaceChild(newBtn, confirmBtn);

          newBtn.addEventListener("click", function () {
            executeDelete(deleteTrigger);
            if (typeof window.closeModal === "function") {
              window.closeModal(confirmModal);
            }
          });
        }
        window.openModal(confirmModal);
      } else {
        if (window.confirm(confirmMessage)) {
          executeDelete(deleteTrigger);
        }
      }
    });

    function executeDelete(trigger) {
      // If inside a table row, animate and remove the row
      const tr = trigger.closest("tr");
      if (tr) {
        tr.style.transition = "all 0.3s ease";
        tr.style.opacity = "0";
        tr.style.transform = "translateX(-20px)";
        setTimeout(() => {
          if (tr.parentNode) tr.parentNode.removeChild(tr);
          if (typeof window.showToast === "function") {
            window.showToast("መረጃው በተሳካ ሁኔታ ተሰርዟል", "success");
          }
        }, 300);
      } else if (trigger.form) {
        trigger.form.submit();
      } else {
        if (typeof window.showToast === "function") {
          window.showToast("ተሰርዟል ✓", "success");
        }
      }
    }
  }

  /* ==========================================================================
     4. ADMIN FORM VALIDATION
     ========================================================================== */
  function initFormValidation() {
    const forms = document.querySelectorAll(".admin-form, [data-validate]");

    forms.forEach((form) => {
      form.setAttribute("novalidate", "true");

      form.addEventListener("submit", function (e) {
        let isValid = true;
        const requiredInputs = form.querySelectorAll("[required], [data-required]");

        requiredInputs.forEach((input) => {
          const val = input.value.trim();
          let errorMsg = "";

          // Clear previous errors
          clearInputError(input);

          if (!val) {
            isValid = false;
            errorMsg = "ይህ ክፍት ቦታ መሞላት አለበት";
          } else if (input.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
            isValid = false;
            errorMsg = "እባክዎ ትክክለኛ የኢሜይል አድራሻ ያስገቡ";
          } else if (input.getAttribute("data-type") === "phone" || input.id.includes("phone")) {
            // Check Ethiopian Phone (09... or +2519...)
            const phoneDigits = val.replace(/[\s\-]/g, "");
            if (!/^(09|\+2519|2519)\d{8}$/.test(phoneDigits)) {
              isValid = false;
              errorMsg = "እባክዎ ትክክለኛ ስልክ ቁጥር ያስገቡ (ለምሳሌ፦ 0918 000 000)";
            }
          }

          if (errorMsg) {
            showInputError(input, errorMsg);
          }
        });

        if (!isValid) {
          e.preventDefault();
          if (typeof window.showToast === "function") {
            window.showToast("እባክዎ ቅጹን በትክክል ይሙሉ", "error");
          }
        } else {
          // Success toast simulation if preventDefault is wanted for client demo
          if (form.getAttribute("data-demo") === "true") {
            e.preventDefault();
            if (typeof window.showToast === "function") {
              window.showToast("መረጃው በተሳካ ሁኔታ ተቀምጧል ✓", "success");
            }
          }
        }
      });
    });

    function showInputError(input, message) {
      input.classList.add("input-error");
      input.style.borderColor = "var(--st-closed)";

      const parent = input.closest(".form-group") || input.parentElement;
      if (parent) {
        let errSpan = parent.querySelector(".form-error");
        if (!errSpan) {
          errSpan = document.createElement("span");
          errSpan.className = "form-error";
          parent.appendChild(errSpan);
        }
        errSpan.textContent = message;
        errSpan.style.display = "block";
      }

      // Clear error as user types
      input.addEventListener(
        "input",
        function () {
          clearInputError(input);
        },
        { once: true }
      );
    }

    function clearInputError(input) {
      input.classList.remove("input-error");
      input.style.borderColor = "";
      const parent = input.closest(".form-group") || input.parentElement;
      if (parent) {
        const errSpan = parent.querySelector(".form-error");
        if (errSpan) {
          errSpan.style.display = "none";
          errSpan.textContent = "";
        }
      }
    }
  }

  /* ==========================================================================
     5. LIVE DATA TABLE SEARCH & ROW FILTERING
     ========================================================================== */
  function initTableSearch() {
    const searchInputs = document.querySelectorAll('[data-table-search], #admin-table-search');

    searchInputs.forEach((input) => {
      const tableSelector = input.getAttribute("data-table-target") || ".table, [data-admin-table]";
      const table = document.querySelector(tableSelector);
      if (!table) return;

      const tbody = table.querySelector("tbody");
      if (!tbody) return;

      input.addEventListener("input", function (e) {
        const q = e.target.value.trim().toLowerCase();
        const rows = Array.from(tbody.querySelectorAll("tr:not(.no-results-row)"));
        let matchCount = 0;

        rows.forEach((row) => {
          const text = row.textContent.toLowerCase();
          const match = text.includes(q);
          row.style.display = match ? "" : "none";
          if (match) matchCount++;
        });

        // Handle empty row
        let emptyRow = tbody.querySelector(".no-results-row");
        if (matchCount === 0) {
          if (!emptyRow) {
            emptyRow = document.createElement("tr");
            emptyRow.className = "no-results-row";
            const colCount = table.querySelectorAll("thead th").length || 6;
            emptyRow.innerHTML = `
              <td colspan="${colCount}" style="text-align:center;padding:2.5rem 1rem;color:var(--neutral-500);">
                <div style="font-weight:600;font-size:1rem;color:var(--royal-800);">ምንም ውጤት አልተገኘም</div>
                <div style="font-size:0.8125rem;margin-top:0.25rem;">ለፍለጋዎ የሚዛመድ መረጃ በሰንጠረዡ ውስጥ የለም።</div>
              </td>
            `;
            tbody.appendChild(emptyRow);
          }
          emptyRow.style.display = "";
        } else if (emptyRow) {
          emptyRow.style.display = "none";
        }
      });
    });
  }

  /* ==========================================================================
     6. IMAGE UPLOAD PREVIEW
     ========================================================================== */
  function initImageUploadPreviews() {
    const uploadContainers = document.querySelectorAll(".file-upload");

    uploadContainers.forEach((container) => {
      const fileInput = container.querySelector('input[type="file"]');
      const previewBox = container.querySelector(".file-upload-preview");
      const nameBox = container.querySelector(".file-upload-name, .truncate");

      if (!fileInput) return;

      container.addEventListener("click", () => fileInput.click());

      fileInput.addEventListener("change", function (e) {
        const file = e.target.files && e.target.files[0];
        if (file) {
          // Check file size limit (5MB)
          if (file.size > 5 * 1024 * 1024) {
            if (typeof window.showToast === "function") {
              window.showToast("የፋይል መጠኑ ከ 5 ሜ.ባ መብለጥ የለበትም", "error");
            }
            fileInput.value = "";
            return;
          }

          if (nameBox) {
            nameBox.textContent = file.name;
          }

          if (file.type.startsWith("image/") && previewBox) {
            const reader = new FileReader();
            reader.onload = function (evt) {
              previewBox.innerHTML = `<img src="${evt.target.result}" alt="Preview" style="width:100%;height:100%;object-fit:cover;"/>`;
            };
            reader.readAsDataURL(file);
          }
        }
      });
    });
  }

  /* ==========================================================================
     INITIALIZATION ON DOM READY
     ========================================================================== */
  document.addEventListener("DOMContentLoaded", function () {
    initAdminSidebar();
    initSidebarAccordion();
    initDeleteConfirmations();
    initFormValidation();
    initTableSearch();
    initImageUploadPreviews();
  });
})();
