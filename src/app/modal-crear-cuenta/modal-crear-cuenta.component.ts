import { Component } from '@angular/core';
import { ModalController } from '@ionic/angular/lazy';
import { finalize } from 'rxjs';
import { AccesoServicio } from '../servicios/acceso';

@Component({
  selector: 'app-modal-crear-cuenta',
  templateUrl: './modal-crear-cuenta.component.html',
  styleUrls: ['./modal-crear-cuenta.component.scss'],
  standalone: false,
})
export class ModalCrearCuentaComponent {
  cedula = '';
  nombre = '';
  apellido = '';
  correo = '';
  clave = '';
  guardando = false;

  constructor(private modalCtrl: ModalController, private servicio: AccesoServicio) {}

  cancelar() {
    return this.modalCtrl.dismiss(undefined, 'cancelar');
  }

  crearCuenta() {
    if (this.guardando) return;

    const datos = {
      accion: 'crearCuenta',
      cedula: this.cedula.trim(),
      nombre: this.nombre.trim(),
      apellido: this.apellido.trim(),
      correo: this.correo.trim(),
      clave: this.clave,
    };

    if (!datos.cedula || !datos.nombre || !datos.apellido || !datos.correo || !datos.clave.trim()) {
      void this.servicio.mostrarMensaje('Completa todos los campos');
      return;
    }

    this.guardando = true;
    this.servicio.postData(datos).pipe(
      finalize(() => { this.guardando = false; }),
    ).subscribe((res: any) => {
      if (res.estado) {
        void this.modalCtrl.dismiss(datos.cedula, 'creada');
      } else {
        void this.servicio.mostrarMensaje(res.mensaje);
      }
    });
  }
}
