<?php
$page_title = "Registro de Compras";
require_once 'auth.php';
require_once 'config.php';
requireLogin();
$conn = getConnection();
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $purchase_number = $_POST['purchase_number'] ?? '';
                $control_number = $_POST['control_number'] ?? '';
                $supplier_id = $_POST['supplier_id'] ?? '';
                $purchase_date = $_POST['purchase_date'] ?? '';
                $purchase_time = $_POST['purchase_time'] ?? '';
                $due_date = empty($_POST['due_date']) ? NULL : $_POST['due_date'];
               $assignment_date = empty($_POST['assignment_date']) ? NULL : $_POST['assignment_date'];
                $operation_code = $_POST['operation_code'] ?? '';
                $order_number = $_POST['order_number'] ?? '';
                $vendor_id = $_POST['vendor_id'] ?? null;
                $taxpayer_type = $_POST['taxpayer_type'] ?? '';
                $purchase_order = $_POST['purchase_order'] ?? '';
                $subtotal_bs = $_POST['subtotal_bs'] ?? 0;
                $subtotal_usd = $_POST['subtotal_usd'] ?? 0;
                $tax_bs = $_POST['tax_bs'] ?? 0;
                $tax_usd = $_POST['tax_usd'] ?? 0;
                $exempt_bs = $_POST['exempt_bs'] ?? 0;
                $exempt_usd = $_POST['exempt_usd'] ?? 0;
                $igtf_percent = $_POST['igtf_percent'] ?? 0;
                $igtf_bs = $_POST['igtf_bs'] ?? 0;
                $igtf_usd = $_POST['igtf_usd'] ?? 0;
                $total_bs = $_POST['total_bs'] ?? 0;
                $total_usd = $_POST['total_usd'] ?? 0;
                $exchange_rate = $_POST['exchange_rate'] ?? 0;
                $notes = $_POST['notes'] ?? '';
                if (empty($purchase_number) || empty($supplier_id) || empty($purchase_date)) {
                    $error = 'Por favor, complete todos los campos obligatorios.';
                } else {
                    $conn->begin_transaction();
                    try {
                        $stmt = $conn->prepare("INSERT INTO purchases (purchase_number, control_number, supplier_id, user_id, purchase_date, purchase_time, due_date, assignment_date, operation_code, order_number, vendor_id, taxpayer_type, purchase_order, subtotal_bs, subtotal_usd, tax_bs, tax_usd, exempt_bs, exempt_usd, igtf_percent, igtf_bs, igtf_usd, total_bs, total_usd, exchange_rate, notes, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("ssiissssssissddddddddddddds", $purchase_number, $control_number, $supplier_id, $_SESSION['user_id'], $purchase_date, $purchase_time, $due_date, $assignment_date, $operation_code, $order_number, $vendor_id, $taxpayer_type, $purchase_order, $subtotal_bs, $subtotal_usd, $tax_bs, $tax_usd, $exempt_bs, $exempt_usd, $igtf_percent, $igtf_bs, $igtf_usd, $total_bs, $total_usd, $exchange_rate, $notes, $total_usd);
                        $stmt->execute();
                        $purchase_id = $conn->insert_id;
                        $stmt->close();
                        if (isset($_POST['details']) && is_array($_POST['details'])) {
                            $stmt_detail = $conn->prepare("INSERT INTO purchase_details (purchase_id, product_code, product_description, quantity, unit_price_usd, tax_type, tax_percent, discount_usd, total_usd) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                            foreach ($_POST['details'] as $detail) {
                                if (!empty($detail['product_description']) && !empty($detail['quantity'])) {
                                    $stmt_detail->bind_param("issddsddd", $purchase_id, $detail['product_code'], $detail['product_description'], $detail['quantity'], $detail['unit_price_usd'], $detail['tax_type'], $detail['tax_percent'], $detail['discount_usd'], $detail['total_usd']);
                                    $stmt_detail->execute();
                                }
                            }
                            $stmt_detail->close();
                        }
                        $conn->commit();
                        $message = 'Compra registrada exitosamente.';
                    } catch (Exception $e) {
                        $conn->rollback();
                        $error = 'Error: ' . $e->getMessage();
                    }
                }
                break;
            case 'delete':
                $purchase_id = (int)$_POST['purchase_id'];
                $stmt = $conn->prepare("DELETE FROM purchases WHERE purchase_id = ?");
                $stmt->bind_param("i", $purchase_id);
                if ($stmt->execute()) { $message = 'Compra eliminada.'; } else { $error = 'Error al eliminar.'; }
                $stmt->close();
                break;
        }
    }
}
$suppliers = $conn->query("SELECT supplier_id, name FROM suppliers ORDER BY name");
$vendors = $conn->query("SELECT vendor_id, name FROM vendors ORDER BY name");
$purchases = $conn->query("SELECT p.*, s.name as supplier_name, u.username FROM purchases p LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id LEFT JOIN users u ON p.user_id = u.user_id ORDER BY p.purchase_date DESC, p.created_at DESC");
require_once 'header.php';
?>
<style>
.purchase-form{background:white;padding:25px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1);margin-bottom:30px}
.form-section{margin-bottom:25px;padding:20px;background:#f8f9fa;border-radius:6px}
.form-section h3{color:#495057;margin-bottom:15px;padding-bottom:10px;border-bottom:2px solid #dee2e6}
.form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:15px}
.form-group{margin-bottom:15px}
.form-group label{display:block;margin-bottom:5px;font-weight:500;color:#495057}
.form-group input,.form-group select,.form-group textarea{width:100%;padding:8px 12px;border:1px solid #ced4da;border-radius:4px;font-size:14px}
.details-table{width:100%;border-collapse:collapse;margin-top:15px}
.details-table th,.details-table td{padding:10px;border:1px solid #dee2e6;text-align:left}
.details-table th{background:#e9ecef;font-weight:600}
.details-table input{width:100%;padding:6px;border:1px solid #ced4da;border-radius:3px}
.btn{padding:10px 20px;border:none;border-radius:4px;cursor:pointer;font-size:14px;font-weight:500}
.btn-success{background:#28a745;color:white}
.btn-danger{background:#dc3545;color:white}
.btn-secondary{background:#6c757d;color:white}
.alert{padding:15px;margin-bottom:20px;border-radius:4px}
.alert-success{background:#d4edda;color:#155724;border:1px solid #c3e6cb}
.alert-danger{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}
.purchases-table{width:100%;background:white;border-collapse:collapse;box-shadow:0 2px 4px rgba(0,0,0,0.1)}
.purchases-table th,.purchases-table td{padding:12px;border:1px solid #dee2e6;text-align:left}
.purchases-table th{background:#007bff;color:white;font-weight:600}
</style>
<div class="container" style="max-width:1400px;margin:0 auto;padding:20px">
<h1>📦 Registro de Compras</h1>
<?php if($message):?><div class="alert alert-success"><?php echo htmlspecialchars($message);?></div><?php endif;?>
<?php if($error):?><div class="alert alert-danger"><?php echo htmlspecialchars($error);?></div><?php endif;?>
<div class="purchase-form"><h2>Nueva Compra</h2>
<form method="POST" id="purchaseForm"><input type="hidden" name="action" value="add">
<div class="form-section"><h3>📄 Datos de la Factura</h3><div class="form-grid">
<div class="form-group"><label>Nº Factura *</label><input type="text" name="purchase_number" required></div>
<div class="form-group"><label>Nº Control</label><input type="text" name="control_number"></div>
<div class="form-group"><label>Fecha de Emisión *</label><input type="date" name="purchase_date" required></div>
<div class="form-group"><label>Hora de Emisión</label><input type="time" name="purchase_time"></div>
<div class="form-group"><label>Fecha de Vencimiento</label><input type="date" name="due_date"></div>
<div class="form-group"><label>Fecha de Asignación</label><input type="date" name="assignment_date"></div>
<div class="form-group"><label>Código de Operación</label><input type="text" name="operation_code"></div>
<div class="form-group"><label>Nº de Pedido</label><input type="text" name="order_number"></div>
<div class="form-group"><label>Orden de Compra (O/C)</label><input type="text" name="purchase_order"></div>
</div></div>
<div class="form-section"><h3>🏢 Datos del Proveedor</h3><div class="form-grid">
<div class="form-group"><label>Proveedor *</label><select name="supplier_id" required><option value="">Seleccione</option>
<?php while($supplier=$suppliers->fetch_assoc()):?><option value="<?php echo $supplier['supplier_id'];?>"><?php echo htmlspecialchars($supplier['name']);?></option><?php endwhile;?></select></div>
<div class="form-group"><label>Vendedor</label><select name="vendor_id"><option value="">Seleccione</option>
<?php while($vendor=$vendors->fetch_assoc()):?><option value="<?php echo $vendor['vendor_id'];?>"><?php echo htmlspecialchars($vendor['name']);?></option><?php endwhile;?></select></div>
<div class="form-group"><label>Tipo de Contribuyente</label><select name="taxpayer_type"><option value="">Seleccione</option><option value="Especial">Especial</option><option value="Ordinario">Ordinario</option></select></div>
</div></div>
<div class="form-section"><h3>📋 Detalles de Productos</h3>
<button type="button" class="btn btn-secondary" onclick="addDetailRow()">+ Agregar Producto</button>
<table class="details-table" id="detailsTable"><thead><tr><th>Código</th><th>Descripción</th><th>Cant.</th><th>Precio Unit. US$</th><th>Tipo IMP</th><th>% IMP</th><th>Desc. US$</th><th>Total US$</th><th>Acción</th></tr></thead>
<tbody id="detailsBody"><tr>
<td><input type="text" name="details[0][product_code]"></td>
<td><input type="text" name="details[0][product_description]"></td>
<td><input type="number" step="0.01" name="details[0][quantity]" onchange="calculateRow(0)"></td>
<td><input type="number" step="0.01" name="details[0][unit_price_usd]" onchange="calculateRow(0)"></td>
<td><select name="details[0][tax_type]" onchange="calculateRow(0)"><option value="G">G (16%)</option><option value="E">E (Exento)</option></select></td>
<td><input type="number" step="0.01" name="details[0][tax_percent]" value="16.00" onchange="calculateRow(0)"></td>
<td><input type="number" step="0.01" name="details[0][discount_usd]" value="0" onchange="calculateRow(0)"></td>
<td><input type="number" step="0.01" name="details[0][total_usd]" readonly></td>
<td><button type="button" class="btn btn-danger" onclick="removeRow(this)">Eliminar</button></td>
</tr></tbody></table></div>
<div class="form-section"><h3>💰 Totales</h3><div class="form-grid">
<div class="form-group"><label>Tasa de Cambio (BCV)</label><input type="number" step="0.0001" name="exchange_rate" id="exchange_rate" onchange="calculateTotals()"></div>
<div class="form-group"><label>Subtotal US$</label><input type="number" step="0.01" name="subtotal_usd" id="subtotal_usd" readonly></div>
<div class="form-group"><label>Subtotal Bs.</label><input type="number" step="0.01" name="subtotal_bs" id="subtotal_bs" readonly></div>
<div class="form-group"><label>IVA US$</label><input type="number" step="0.01" name="tax_usd" id="tax_usd" readonly></div>
<div class="form-group"><label>IVA Bs.</label><input type="number" step="0.01" name="tax_bs" id="tax_bs" readonly></div>
<div class="form-group"><label>IGTF %</label><input type="number" step="0.01" name="igtf_percent" id="igtf_percent" value="3.00" onchange="calculateTotals()"></div>
<div class="form-group"><label>IGTF US$</label><input type="number" step="0.01" name="igtf_usd" id="igtf_usd" readonly></div>
<div class="form-group"><label>IGTF Bs.</label><input type="number" step="0.01" name="igtf_bs" id="igtf_bs" readonly></div>
<div class="form-group"><label><strong>Total US$</strong></label><input type="number" step="0.01" name="total_usd" id="total_usd" readonly style="font-weight:bold;font-size:16px"></div>
<div class="form-group"><label><strong>Total Bs.</strong></label><input type="number" step="0.01" name="total_bs" id="total_bs" readonly style="font-weight:bold;font-size:16px"></div>
</div></div>
<div class="form-section"><h3>📝 Notas</h3><div class="form-group"><textarea name="notes" rows="3"></textarea></div></div>
<div style="text-align:center;margin-top:20px"><button type="submit" class="btn btn-success" style="font-size:16px;padding:12px 40px">💾 Guardar Compra</button></div>
</form></div>
<div style="margin-top:40px"><h2>📊 Listado de Compras</h2>
<table class="purchases-table"><thead><tr><th>ID</th><th>Nº Factura</th><th>Nº Control</th><th>Proveedor</th><th>Fecha</th><th>Total US$</th><th>Total Bs.</th><th>Usuario</th><th>Acciones</th></tr></thead>
<tbody><?php while($purchase=$purchases->fetch_assoc()):?><tr>
<td><?php echo $purchase['purchase_id'];?></td>
<td><?php echo htmlspecialchars($purchase['purchase_number']??'N/A');?></td>
<td><?php echo htmlspecialchars($purchase['control_number']??'N/A');?></td>
<td><?php echo htmlspecialchars($purchase['supplier_name']);?></td>
<td><?php echo date('d/m/Y',strtotime($purchase['purchase_date']));?></td>
<td>$<?php echo number_format($purchase['total_usd']??$purchase['total_amount'],2);?></td>
<td>Bs. <?php echo number_format($purchase['total_bs']??0,2);?></td>
<td><?php echo htmlspecialchars($purchase['username']);?></td>
<td><form method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="purchase_id" value="<?php echo $purchase['purchase_id'];?>"><button type="submit" class="btn btn-danger" style="padding:5px 10px;font-size:12px">Eliminar</button></form></td>
</tr><?php endwhile;?></tbody></table></div></div>
<script>
let rowCount=1;
function addDetailRow(){const tbody=document.getElementById('detailsBody');const row=document.createElement('tr');row.innerHTML=`<td><input type="text" name="details[${rowCount}][product_code]"></td><td><input type="text" name="details[${rowCount}][product_description]"></td><td><input type="number" step="0.01" name="details[${rowCount}][quantity]" onchange="calculateRow(${rowCount})"></td><td><input type="number" step="0.01" name="details[${rowCount}][unit_price_usd]" onchange="calculateRow(${rowCount})"></td><td><select name="details[${rowCount}][tax_type]" onchange="calculateRow(${rowCount})"><option value="G">G (16%)</option><option value="E">E (Exento)</option></select></td><td><input type="number" step="0.01" name="details[${rowCount}][tax_percent]" value="16.00" onchange="calculateRow(${rowCount})"></td><td><input type="number" step="0.01" name="details[${rowCount}][discount_usd]" value="0" onchange="calculateRow(${rowCount})"></td><td><input type="number" step="0.01" name="details[${rowCount}][total_usd]" readonly></td><td><button type="button" class="btn btn-danger" onclick="removeRow(this)">Eliminar</button></td>`;tbody.appendChild(row);rowCount++}
function removeRow(button){button.closest('tr').remove();calculateTotals()}
function calculateRow(index){const quantity=parseFloat(document.querySelector(`input[name="details[${index}][quantity]"]`).value)||0;const unitPrice=parseFloat(document.querySelector(`input[name="details[${index}][unit_price_usd]"]`).value)||0;const discount=parseFloat(document.querySelector(`input[name="details[${index}][discount_usd]"]`).value)||0;const total=(quantity*unitPrice)-discount;document.querySelector(`input[name="details[${index}][total_usd]"]`).value=total.toFixed(2);calculateTotals()}
function calculateTotals(){let subtotal=0;let taxAmount=0;const totalInputs=document.querySelectorAll('input[name$="[total_usd]"]');totalInputs.forEach((input,index)=>{const rowTotal=parseFloat(input.value)||0;subtotal+=rowTotal;const taxType=document.querySelector(`select[name="details[${index}][tax_type]"]`).value;const taxPercent=parseFloat(document.querySelector(`input[name="details[${index}][tax_percent]"]`).value)||0;if(taxType==='G'){taxAmount+=(rowTotal*taxPercent/100)}});const exchangeRate=parseFloat(document.getElementById('exchange_rate').value)||0;const igtfPercent=parseFloat(document.getElementById('igtf_percent').value)||0;const igtfUsd=((subtotal+taxAmount)*igtfPercent/100);const totalUsd=subtotal+taxAmount+igtfUsd;document.getElementById('subtotal_usd').value=subtotal.toFixed(2);document.getElementById('subtotal_bs').value=(subtotal*exchangeRate).toFixed(2);document.getElementById('tax_usd').value=taxAmount.toFixed(2);document.getElementById('tax_bs').value=(taxAmount*exchangeRate).toFixed(2);document.getElementById('igtf_usd').value=igtfUsd.toFixed(2);document.getElementById('igtf_bs').value=(igtfUsd*exchangeRate).toFixed(2);document.getElementById('total_usd').value=totalUsd.toFixed(2);document.getElementById('total_bs').value=(totalUsd*exchangeRate).toFixed(2)}
</script>
<?php require_once 'footer.php';$conn->close();?>
