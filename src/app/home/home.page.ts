import { Component } from '@angular/core';
import { AccesoServicio } from '../servicios/acceso';
import { ModalController, NavController } from '@ionic/angular/lazy';
import { ModalCrearCuentaComponent } from '../modal-crear-cuenta/modal-crear-cuenta.component';

@Component({
  selector: 'app-home',
  templateUrl: 'home.page.html',
  styleUrls: ['home.page.scss'],
  standalone: false,
})
export class HomePage {

  txtusuario:string=''
  txtclave:string=''

  constructor(public servicio:AccesoServicio,
              public navCtrl: NavController,
              private modalCtrl: ModalController)
              {}

  async abrirCrearCuenta()
  {
    const modal = await this.modalCtrl.create({ component: ModalCrearCuentaComponent });
    await modal.present();
    const { data, role } = await modal.onDidDismiss<string>();
    if (role === 'creada' && data) {
      this.txtusuario = data;
      this.txtclave = '';
      await this.servicio.mostrarMensaje('Cuenta creada correctamente');
    }
  }

  loggin()
  {
    const datos={
      accion:'loggin',
      usuario:this.txtusuario,
      clave: this.txtclave
    }

    this.servicio.postData(datos).subscribe(async (res:any)=>{
      if(res.estado)
      {
        await this.servicio.crearSesion('cod_persona', String(res.codigo))
        await this.navCtrl.navigateRoot('/menu')
        await this.servicio.mostrarMensaje('Sesión iniciada correctamente')
      }
      else
      {
        this.servicio.mostrarMensaje(res.mensaje)
      }
    })
  }

}
