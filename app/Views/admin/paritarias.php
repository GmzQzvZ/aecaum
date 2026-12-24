<?php include PARTIALS_PATH . '/sidebar-admin.php'; ?>

<div class="main-content">
   <div class="page-header">
      <div>
         <h1><i class="ti ti-file-certificate"></i> Paritarias</h1>
         <p>Gestión de planillas salariales y acuerdos paritarios por año</p>
      </div>
   </div>

   <?php if ($success === 'paritaria_created'): ?><div class="alert-success"><i class="ti ti-circle-check"></i> Documento cargado correctamente.</div><?php endif; ?>
   <?php if ($success === 'paritaria_updated'): ?><div class="alert-success"><i class="ti ti-circle-check"></i> Documento actualizado correctamente.</div><?php endif; ?>
   <?php if ($success === 'paritaria_deleted'): ?><div class="alert-success"><i class="ti ti-circle-check"></i> Documento eliminado correctamente.</div><?php endif; ?>
   <?php if ($error === 'invalid_data'): ?><div class="alert-error"><i class="ti ti-alert-circle"></i> Revisá el título, el año y el tipo de documento.</div><?php elseif ($error === 'upload_too_large'): ?><div class="alert-error"><i class="ti ti-alert-circle"></i> El tamaño total de los PDF supera el límite permitido para la carga.</div><?php elseif ($error === 'invalid_file'): ?><div class="alert-error"><i class="ti ti-alert-circle"></i> Todos los archivos deben ser PDF válidos.</div><?php elseif ($error === 'upload_failed'): ?><div class="alert-error"><i class="ti ti-alert-circle"></i> No se pudo cargar el archivo. Verificá los PDF y los permisos de carga.</div><?php elseif ($error === 'save_failed'): ?><div class="alert-error"><i class="ti ti-alert-circle"></i> Los archivos se cargaron, pero no se pudo guardar el registro. Revisá que la tabla paritarias esté actualizada.</div><?php elseif ($error === 'delete_failed'): ?><div class="alert-error"><i class="ti ti-alert-circle"></i> No se pudo eliminar el documento.</div><?php endif; ?>

   <div class="panel-card">
      <h3><i class="ti ti-upload"></i> Cargar documento</h3>
      <form method="POST" action="<?= APP_URL ?>/admin/paritarias" enctype="multipart/form-data">
         <input type="hidden" name="action" value="create_paritaria">
         <div class="form-group">
            <label for="paritaria-title">Título *</label>
            <input id="paritaria-title" type="text" name="title" maxlength="255" required placeholder="Título del documento">
         </div>
         <div class="form-row">
            <div class="form-group">
               <label for="paritaria-year">Año *</label>
               <input id="paritaria-year" type="number" name="year" min="1900" max="9999" value="<?= date('Y') ?>" required>
            </div>
            <div class="form-group">
               <label for="paritaria-category">Tipo de documento *</label>
               <select id="paritaria-category" name="category" required>
                  <option value="planillas_salariales">Planillas salariales</option>
                  <option value="acuerdos_paritarios">Acuerdos paritarios</option>
               </select>
            </div>
         </div>
         <div class="form-group">
            <label for="paritaria-document">Documento (PDF) *</label>
            <input id="paritaria-document" type="file" name="document" required accept="application/pdf,.pdf">
         </div>
         <button type="submit" class="btn-primary-sm"><i class="ti ti-upload"></i> Cargar documento</button>
      </form>
   </div>

   <div class="panel-card">
      <h3><i class="ti ti-list"></i> Documentos cargados (<?= count($documents) ?>)</h3>
      <?php if (empty($documents)): ?>
         <div class="empty-state"><i class="ti ti-file-off"></i><p>No hay documentos de paritarias cargados aún.</p></div>
      <?php else: ?>
         <div style="overflow-x:auto;">
            <table class="paritarias-admin-table">
               <thead><tr><th>Año</th><th>Título</th><th>Tipo</th><th>Archivo</th><th>Acciones</th></tr></thead>
               <tbody>
                  <?php foreach ($documents as $document): ?>
                     <tr>
                        <td><?= (int) $document['year'] ?></td>
                        <td><?= htmlspecialchars($document['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $document['category'] === 'planillas_salariales' ? 'Planillas salariales' : 'Acuerdos paritarios' ?></td>
                        <td>
                           <a href="<?= APP_URL ?>/<?= htmlspecialchars($document['document_path'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Ver PDF</a>
                           <?php if (!empty($document['homologacion_path'])): ?><br><a href="<?= APP_URL ?>/<?= htmlspecialchars($document['homologacion_path'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Ver homologación</a><?php endif; ?>
                        </td>
                        <td>
                           <div class="paritaria-actions">
                              <button type="button" class="btn-action-icon" title="Editar registro" aria-label="Editar registro" data-edit-paritaria
                                 data-id="<?= (int) $document['id'] ?>"
                                 data-title="<?= htmlspecialchars($document['title'], ENT_QUOTES, 'UTF-8') ?>"
                                 data-year="<?= (int) $document['year'] ?>"
                                 data-category="<?= htmlspecialchars($document['category'], ENT_QUOTES, 'UTF-8') ?>">
                                 <i class="ti ti-edit"></i>
                              </button>
                              <form method="POST" action="<?= APP_URL ?>/admin/paritarias" onsubmit="return confirm('¿Eliminar este documento?')">
                                 <input type="hidden" name="action" value="delete_paritaria">
                                 <input type="hidden" name="paritaria_id" value="<?= (int) $document['id'] ?>">
                                 <button type="submit" class="btn-danger-icon" title="Eliminar" aria-label="Eliminar"><i class="ti ti-trash"></i></button>
                              </form>
                           </div>
                        </td>
                     </tr>
                  <?php endforeach; ?>
               </tbody>
            </table>
         </div>
      <?php endif; ?>
   </div>
</div>

<div class="modal-overlay" id="modal-edit-paritaria" onclick="if(event.target===this)this.classList.remove('show')">
   <div class="modal-box">
      <h4><i class="ti ti-edit"></i> Editar documento</h4>
      <form method="POST" action="<?= APP_URL ?>/admin/paritarias" enctype="multipart/form-data">
         <input type="hidden" name="action" value="update_paritaria">
         <input type="hidden" name="paritaria_id" id="edit-paritaria-id">
         <div class="form-group">
            <label for="edit-paritaria-title">Título *</label>
            <input id="edit-paritaria-title" type="text" name="title" maxlength="255" required>
         </div>
         <div class="form-row">
            <div class="form-group">
               <label for="edit-paritaria-year">Año *</label>
               <input id="edit-paritaria-year" type="number" name="year" min="1900" max="9999" required>
            </div>
            <div class="form-group">
               <label for="edit-paritaria-category">Tipo de documento *</label>
               <select id="edit-paritaria-category" name="category" required>
                  <option value="planillas_salariales">Planillas salariales</option>
                  <option value="acuerdos_paritarios">Acuerdos paritarios</option>
               </select>
            </div>
         </div>
         <p class="paritaria-edit-help">Dejá vacío un archivo para conservar el actual.</p>
         <div class="form-group">
            <label for="edit-paritaria-document">Documento (PDF)</label>
            <input id="edit-paritaria-document" type="file" name="document" accept="application/pdf,.pdf">
         </div>
         <div class="form-group">
            <label for="edit-paritaria-homologacion">Homologación (PDF)</label>
            <input id="edit-paritaria-homologacion" type="file" name="homologacion" accept="application/pdf,.pdf">
         </div>
         <div style="display:flex;gap:12px;margin-top:8px;">
            <button type="submit" class="btn-primary-sm"><i class="ti ti-device-floppy"></i> Guardar cambios</button>
            <button type="button" class="btn-primary-sm" style="background:#6b7280;" onclick="document.getElementById('modal-edit-paritaria').classList.remove('show')">Cancelar</button>
         </div>
      </form>
   </div>
</div>

<style>
.paritarias-admin-table{width:100%;border-collapse:collapse;color:#334155;font-size:14px}.paritarias-admin-table th,.paritarias-admin-table td{padding:12px 14px;border-bottom:1px solid #e5e7eb;text-align:left;vertical-align:middle}.paritarias-admin-table th{background:#f8fafc;color:#0b477d;font-weight:700}.paritarias-admin-table a{color:#0878a9;text-decoration:none}.paritarias-admin-table a:hover{text-decoration:underline}.paritaria-actions{display:flex;align-items:center;gap:8px}.paritaria-actions form{margin:0}.btn-action-icon,.btn-danger-icon{display:inline-grid;width:34px;height:34px;place-items:center;border:0;border-radius:7px;cursor:pointer;font-size:16px}.btn-action-icon{background:#e8f4fa;color:#0878a9}.btn-danger-icon{background:#fee2e2;color:#b91c1c}.paritaria-edit-help{margin:0 0 12px;color:#64748b;font-size:13px}@media(max-width:600px){.paritarias-admin-table{font-size:12px}.paritarias-admin-table th,.paritarias-admin-table td{padding:9px 10px}}
</style>

<script>
document.querySelectorAll('[data-edit-paritaria]').forEach(function (button) {
   button.addEventListener('click', function () {
      document.getElementById('edit-paritaria-id').value = button.dataset.id;
      document.getElementById('edit-paritaria-title').value = button.dataset.title;
      document.getElementById('edit-paritaria-year').value = button.dataset.year;
      document.getElementById('edit-paritaria-category').value = button.dataset.category;
      document.getElementById('edit-paritaria-document').value = '';
      document.getElementById('edit-paritaria-homologacion').value = '';
      document.getElementById('modal-edit-paritaria').classList.add('show');
   });
});
</script>
