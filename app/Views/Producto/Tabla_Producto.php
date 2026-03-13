<?= $this->extend('Views/Dashboard/plantilla'); ?>

<?= $this->section('T_producto'); ?>

<<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Tabla de productos disponibles</h3>
          </div>
          <!-- /.card-header -->

          <div class="card-body">
            <table id="example2" class="table table-bordered table-hover">
              <thead>
                <tr>
                
                  <th>Código</th>
                  <th style="width: 70%;" class="text-center">Producto</th>
                  <th>Precio Proveedor</th>
                  <th style="width: 5%;" class="text-center">Acciones</th>
                  <th style="width: 0%;" class="text-center">on/of</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>001</td>
                  <td>Computadora HP</td>
                  <td>450.00</td>
                  <td>
                    <!-- Botón Modificar -->
                    <span style="margin-left: 5%;"></span>
                    <button class="btn btn btn-primary btn-sm" onclick="llenarFormulario('001', 'Computadora HP', '450.00')">
                        <i class="fas fa-edit"></i>
                      </button>
                   
                  </td>

                  <td>
                    
                  <span style="margin-left: 20px;"></span>
                    <input type="checkbox" class="toggle-status" data-id="003" checked>
                  </td>
                </tr>
                <tr>
                  <td>002</td>
                  <td>Monitor Samsung</td>
                  <td>150.00</td>
                  <td>
                    <div>
                    <span style="margin-left: 5%;"></span>
                    <button class="btn btn-primary btn-sm" onclick="llenarFormulario('001', 'Computadora HP', '450.00')">
                        <i class="fas fa-edit"></i>
                      </button>
                    
                    
                  </td>
                  <td>
                  <span style="margin-left: 20px;"></span>
                    <input type="checkbox" class="toggle-status" data-id="003" checked>
                  </td>
                </tr>
                <tr>
                  <td>003</td>
                  <td>Teclado Mecánico</td>
                  <td>50.00</td>
                  <td>
                  <span style="margin-left: 5%;"></span>
                  <button class="btn btn-primary btn-sm" onclick="llenarFormulario('001', 'Computadora HP', '450.00')">
                        <i class="fas fa-edit"></i>
                      </button>
                    <span style="margin-left: 150px;"></span>
                    
                  </td>
                  <td>
                    <span style="margin-left: 20px;"></span>
                    <input type="checkbox" class="toggle-status" data-id="003" checked>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div>
  <!-- /.container-fluid -->
</section>
<!-- /.content -->

    <?= $this->endSection();?>