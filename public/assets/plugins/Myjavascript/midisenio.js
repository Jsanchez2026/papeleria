
  $(function () {
  if (!$.fn.DataTable.isDataTable("#example2")) {
    $("#example2").DataTable({
      "responsive": true,
      "lengthChange": false,
      "autoWidth": false,
      "paging": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "buttons": [
        { extend: "copy", text: "Copiar" },
        { extend: "csv", text: "CSV" },
        { extend: "excel", text: "Excel" },
        { extend: "pdf", text: "PDF" },
        { extend: "print", text: "Imprimir" },
        { extend: "colvis", text: "Columnas" }
      ]
    }).buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)');
  }
});




//Script para llenar el formulario y cambiar estado PERO AUN NO LO HEMOS UTILIZADO

  function llenarFormulario(codigo, producto, precio) {
    document.getElementById("codigoProducto").value = codigo;
    document.getElementById("nombreProducto").value = producto;
    document.getElementById("precioProducto").value = precio;
  }

  // Detectar cambios en la casilla de activación
  document.querySelectorAll('.toggle-status').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
      let productoID = this.getAttribute("data-id");
      let estado = this.checked ? 1 : 0; // 1 = Activo, 0 = Inactivo
      console.log(`Producto ${productoID} ahora está en estado: ${estado}`);
      
      // Aquí puedes hacer una petición AJAX para actualizar el estado en la base de datos
      /*
      fetch('/ruta/del/controlador', {
        method: 'POST',
        body: JSON.stringify({ id: productoID, estado: estado }),
        headers: { "Content-Type": "application/json" }
      }).then(response => response.json())
        .then(data => console.log(data));
      */
    });
  });

 // ESTE DE AQUI ES PARA USAR LOS FORMUALRIOS DE BOOPSTRAP
      
 
  $(document).ready(function() {
   // Para comprobar si jQuery se está ejecutando -> console.log("jQuery está funcionando"); 
    $('.datepicker').datepicker({
      format: 'yyyy-mm-dd', // Formato de fecha
      autoclose: true,      // Cierra automáticamente al seleccionar
      language: 'es', // Configuración del idioma
      todayHighlight: true  // Resalta la fecha actual
    });
  });

