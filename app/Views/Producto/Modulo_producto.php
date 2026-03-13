<?= $this->extend('Views/Dashboard/plantilla'); ?>

<?= $this->section('F_producto'); ?>
<section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">     <!-- tamaño del formulario -->
            <!-- general form elements -->
<div class="card card-primary">
              <div class="card-header text-center">
                <h3 class="card-title  w-100">INGRESE EL PRODUCTO</h3>
              </div>
              <!-- /.card-header -->
            
              <!-- form start -->
<form>
  <div class="card-body">
    <div class="row ">
      <!-- Primera columna: Proveedor y Código -->
      <div class="col-md-8 ">

      <div class="form-group ">
  <div class="row">
    <!-- Select del proveedor -->
    <div class="col-md-6">
      <label for="selectProveedor">Proveedor*</label>
      <select class="form-control" id="selectProveedor" onchange="cargarCodigoProveedor()">
        <option value="">Seleccione un proveedor</option>
        <option value="PROV001">Proveedor 1</option>
        <option value="PROV002">Proveedor 2</option>
        <option value="PROV003">Proveedor 3</option>
        <!-- Aquí se pueden cargar dinámicamente desde la BD -->
      </select>
    </div>

    
  
  

    <!-- Input de código del proveedor   readonly autocomplete="off"-->
    
    <div class="col-md-6">
      <label for="codigoProveedor">Código*</label>
      <input type="text" class="form-control" id="codigoProveedor" placeholder="Código" readonly>
    </div>
  </div>
</div>



<div class="form-group">
          <label for="descripcion">Codigo de Producto*</label>
          <input type="text" class="form-control" id="descripcion" placeholder="Ingrese codigo">
        </div>


        <div class="form-group">
          <label for="descripcion">Descripción*</label>
          <input type="text" class="form-control" id="descripcion" placeholder="Ingrese descripción">
        </div>

        <div class="form-group">
          <label for="precioProveedor">Precio Proveedor*</label>
          <input type="text" class="form-control" id="precioProveedor" placeholder="Ingrese precio">
        </div>
        <div class="form-group w-100">
        <div class="form-group ">
  <div class="row">
    <!-- casilla para guardar imagen-->
    <div class="col-md-9">
<label for="imagen">Seleccione imagen</label>
          <div class="input-group ">
            <div class="custom-file ">
              <input type="file" class="custom-file-input " id="imagen" onchange="mostrarImagen(event)">
              <label class="custom-file-label " for="imagen">Seleccione el archivo</label>
            </div>
          </div>  
      </select>
    </div>
    <!-- activar desactivar producto -->
    <div class="col-md-2">
    
<label for="imagen">activo/inactivo</label>
<span style="margin-left: 56%;">
                    <input type="checkbox"  class="toggle-status" data-id="003" checked>
                    </span>
                    </div>
  </div>
  </div>
        </div>
      </div>

      <!-- Segunda columna: Vista previa de la imagen -->
      <div class="col-md-4 d-flex align-items-center justify-content-center">
        <div class="border rounded" style="width: 170px; height: 170px; overflow: hidden;">
          <img id="vistaPrevia" src="" alt="Vista previa" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover; display: none;">
        </div>
      </div>
    </div>
  </div>

  <div class="card-footer">
    <button type="submit" class="btn btn-primary w-100">Guardar</button>
  </div>
</form>
</div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
  <!--  desactiva cajaText : readonly autocomplete="off"-->
    <?= $this->endSection();?>


