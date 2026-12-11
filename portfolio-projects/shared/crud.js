/*
 * Shared static CRUD engine for the portfolio mini projects.
 * GitHub Pages cannot run PHP/MySQL, so records live in the visitor's
 * browser (localStorage). Validation rules mirror the original PHP versions
 * (kept in each project's php-version/ folder).
 */
(function () {
  "use strict";

  function esc(v) {
    return String(v == null ? "" : v)
      .replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;").replace(/'/g, "&#39;");
  }

  window.initCrud = function (cfg) {
    var app = document.getElementById("app");
    var STORE_KEY = "portfolio-crud:" + cfg.key;
    var memory = null; // fallback if localStorage is blocked

    function seed() {
      var rows = cfg.seed.map(function (r, i) {
        var o = { id: i + 1 };
        cfg.fields.forEach(function (f) { o[f.name] = String(r[f.name]); });
        return o;
      });
      return { nextId: rows.length + 1, rows: rows };
    }

    function load() {
      if (memory) return memory;
      try {
        var raw = localStorage.getItem(STORE_KEY);
        if (raw) {
          var data = JSON.parse(raw);
          if (data && Array.isArray(data.rows)) return data;
        }
      } catch (e) { /* ignore */ }
      var fresh = seed();
      save(fresh);
      return fresh;
    }

    function save(data) {
      try { localStorage.setItem(STORE_KEY, JSON.stringify(data)); memory = null; }
      catch (e) { memory = data; }
    }

    function find(id) {
      var n = parseInt(id, 10);
      if (!/^[0-9]+$/.test(String(id)) || n < 1) return null;
      var rows = load().rows;
      for (var i = 0; i < rows.length; i++) if (rows[i].id === n) return rows[i];
      return null;
    }

    function fmt(field, value) {
      if (field.format) return field.format(value);
      return value;
    }

    function cell(field, value) {
      var text = esc(fmt(field, value));
      if (field.badge) {
        var cls = field.badge(value) || "muted";
        return '<span class="badge ' + cls + '">' + text + "</span>";
      }
      return text;
    }

    function validate(values) {
      var errors = [];
      cfg.fields.forEach(function (f) {
        var v = values[f.name];
        if (v === "") errors.push(f.label + " is required.");
        else if (f.max && Array.from(v).length > f.max)
          errors.push(f.label + " must not exceed " + f.max + " characters.");
      });
      cfg.fields.forEach(function (f) {
        var v = values[f.name];
        if (v !== "" && f.check) {
          var msg = f.check(v);
          if (msg) errors.push(msg);
        }
      });
      if (cfg.formCheck) cfg.formCheck(values, errors);
      return errors;
    }

    function readForm(form) {
      var vals = {};
      cfg.fields.forEach(function (f) {
        vals[f.name] = (form.elements[f.name].value || "").trim();
      });
      return vals;
    }

    function header(title, sub) {
      return '<div class="topbar"><a class="back" href="../../index.html#projects">&larr; Back to portfolio</a></div>' +
        "<header style=\"margin-bottom:22px\"><h1>" + title + "</h1>" +
        (sub ? '<p class="subtitle">' + sub + "</p>" : "") + "</header>";
    }

    function footer() {
      return '<footer class="note">Demo version for GitHub Pages: data is saved in this browser only. ' +
        '<a href="php-version/README.md">View the original PHP/MySQL version</a>.</footer>';
    }

    function notFound() {
      return '<div class="panel"><h2>Record not found</h2><p class="empty">Record not found. The ID is missing, invalid, or does not exist.</p>' +
        '<p><a class="btn" href="#/">Back</a></p></div>';
    }

    /* ---------- views ---------- */
    function viewList() {
      var rows = load().rows.slice().sort(function (a, b) { return b.id - a.id; });
      var html = header(cfg.title, cfg.subtitle) +
        '<div class="notice">Data is saved in your browser only (nothing is sent to a server). ' +
        '<button type="button" class="btn small" id="reset">Reset sample data</button></div>' +
        '<div class="panel"><div class="actions-row"><a class="btn primary" href="#/new">Add New</a></div>';
      if (!rows.length) {
        html += '<p class="empty">No records found.</p>';
      } else {
        html += '<div class="table-scroll"><table><thead><tr><th>ID</th>';
        cfg.fields.forEach(function (f) { html += "<th>" + esc(f.label) + "</th>"; });
        html += "<th>Actions</th></tr></thead><tbody>";
        rows.forEach(function (r) {
          html += "<tr><td>" + r.id + "</td>";
          cfg.fields.forEach(function (f) { html += "<td>" + cell(f, r[f.name]) + "</td>"; });
          html += '<td class="actions"><a class="btn small" href="#/view/' + r.id + '">View</a>' +
            '<a class="btn small" href="#/edit/' + r.id + '">Edit</a>' +
            '<a class="btn small" href="#/delete/' + r.id + '">Delete</a></td></tr>';
        });
        html += "</tbody></table></div>";
      }
      html += "</div>" + footer();
      app.innerHTML = html;
      document.getElementById("reset").addEventListener("click", function () {
        if (confirm("Reset all records back to the original sample data?")) {
          save(seed()); render();
        }
      });
    }

    function viewDetail(id) {
      var r = find(id);
      if (!r) { app.innerHTML = header(cfg.title) + notFound() + footer(); return; }
      var html = header("View " + cfg.entity) + '<div class="panel"><table class="detail"><tbody>' +
        "<tr><th>ID</th><td>" + r.id + "</td></tr>";
      cfg.fields.forEach(function (f) {
        html += "<tr><th>" + esc(f.label) + "</th><td>" + cell(f, r[f.name]) + "</td></tr>";
      });
      html += '</tbody></table><p style="margin-top:18px"><a class="btn" href="#/">Back</a> ' +
        '<a class="btn" href="#/edit/' + r.id + '">Edit</a></p></div>' + footer();
      app.innerHTML = html;
    }

    function fieldHtml(f, value) {
      var id = "f_" + f.name, v = esc(value), req = " required";
      var input;
      if (f.type === "select") {
        input = '<select id="' + id + '" name="' + f.name + '"' + req + '><option value="">-- Select --</option>';
        f.options.forEach(function (o) {
          input += '<option value="' + esc(o) + '"' + (String(value) === String(o) ? " selected" : "") + ">" + esc(o) + "</option>";
        });
        input += "</select>";
      } else {
        var attrs = f.type === "number" ? ' min="' + (f.min != null ? f.min : 0) + '" step="' + (f.step || 1) + '"' : "";
        if (f.max) attrs += ' maxlength="' + f.max + '"';
        input = '<input type="' + (f.type || "text") + '" id="' + id + '" name="' + f.name + '"' + attrs + ' value="' + v + '"' + req + ">";
      }
      return '<div class="field"><label for="' + id + '">' + esc(f.label) + "</label>" + input + "</div>";
    }

    function viewForm(id, values, errors) {
      var editing = id != null;
      var r = editing ? find(id) : null;
      if (editing && !r) { app.innerHTML = header(cfg.title) + notFound() + footer(); return; }
      if (!values) {
        values = {};
        cfg.fields.forEach(function (f) { values[f.name] = editing ? r[f.name] : ""; });
      }
      var html = header(editing ? "Edit " + cfg.entity + " #" + r.id : "Add New " + cfg.entity) + '<div class="panel">';
      if (errors && errors.length) {
        html += '<ul class="errors" role="alert">' + errors.map(function (e) { return "<li>" + esc(e) + "</li>"; }).join("") + "</ul>";
      }
      html += '<form id="form" novalidate>';
      cfg.fields.forEach(function (f) { html += fieldHtml(f, values[f.name]); });
      html += '<div class="form-actions"><button class="btn primary" type="submit">' + (editing ? "Update" : "Save") +
        '</button><a class="cancel" href="#/">Cancel</a></div></form></div>' + footer();
      app.innerHTML = html;

      document.getElementById("form").addEventListener("submit", function (ev) {
        ev.preventDefault();
        var vals = readForm(ev.target);
        var errs = validate(vals);
        if (errs.length) { viewForm(id, vals, errs); window.scrollTo(0, 0); return; }
        var data = load();
        if (editing) {
          var row = data.rows.filter(function (x) { return x.id === r.id; })[0];
          if (row) cfg.fields.forEach(function (f) { row[f.name] = vals[f.name]; });
        } else {
          var o = { id: data.nextId++ };
          cfg.fields.forEach(function (f) { o[f.name] = vals[f.name]; });
          data.rows.push(o);
        }
        save(data);
        location.hash = "#/";
      });
    }

    function viewDelete(id) {
      var r = find(id);
      if (!r) { app.innerHTML = header(cfg.title) + notFound() + footer(); return; }
      var html = header("Delete " + cfg.entity) +
        '<div class="panel"><p class="warn-text">Are you sure you want to delete this record? This cannot be undone.</p>' +
        '<table class="detail"><tbody><tr><th>ID</th><td>' + r.id + "</td></tr>";
      cfg.fields.slice(0, 2).forEach(function (f) {
        html += "<tr><th>" + esc(f.label) + "</th><td>" + cell(f, r[f.name]) + "</td></tr>";
      });
      html += '</tbody></table><div class="form-actions" style="margin-top:18px">' +
        '<button class="btn danger" id="confirm" type="button">Confirm Delete</button>' +
        '<a class="cancel" href="#/">Cancel</a></div></div>' + footer();
      app.innerHTML = html;
      document.getElementById("confirm").addEventListener("click", function () {
        var data = load();
        data.rows = data.rows.filter(function (x) { return x.id !== r.id; });
        save(data);
        location.hash = "#/";
      });
    }

    /* ---------- router ---------- */
    function render() {
      var parts = (location.hash.replace(/^#\/?/, "") || "").split("/");
      var route = parts[0], id = parts[1];
      document.title = cfg.title;
      if (route === "new") viewForm(null);
      else if (route === "edit") viewForm(id !== undefined ? id : "");
      else if (route === "view") viewDetail(id !== undefined ? id : "");
      else if (route === "delete") viewDelete(id !== undefined ? id : "");
      else viewList();
      window.scrollTo(0, 0);
    }
    window.addEventListener("hashchange", render);
    render();
  };
})();
