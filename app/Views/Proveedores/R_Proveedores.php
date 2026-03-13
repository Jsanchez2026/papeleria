<?= $this->extend('Views/Dashboard/plantilla'); ?>

<?= $this->section('F_proveedores'); ?>

<section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">     <!-- tamaño del formulario -->
            <!-- general form elements -->
<div class="card card-primary">
              <div class="card-header text-center">
                <h3 class="card-title  w-100">ESTA ES LA PLANTILLA PARA PROVEEDORES</h3>
              </div>
              <!-- /.card-header -->
              

              <!-- form start -->
     
   <form>

                <div class="card-body">
                 
                <div class="form-group">
      
      <label for="fecha">Seleccionar Fecha:</label>
      <div class="input-group date">
      <input type="text" class="form-control datepicker"  id="fecha" name="fecha" placeholder="año-mes-dia">  
      <div class="input-group-append">
          <span class="input-group-text"><i class="fa fa-calendar"></i></span>
        </div>
    </div>  
    </div>  
          
                <div class="form-group">

                    <label for="exampleInputEmail1">NOMBRE PROVEEDOR</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Ingrese el codigo">
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">DIRECCION</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="ingrese descripcion">
                  </div>
                   <div class="form-group">
                    <label for="exampleInputPassword1">TELEFONO</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="ingrese precio">
                  </div>
                  <div class="form-group">
                    
                      <div class="card-footer">
                  <button type="submit" class="btn btn-primary w-100">Guardar</button>
                </div>

                  </div>
                </div>
                <!-- /.card-body -->

                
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

    <?= $this->endSection();?>