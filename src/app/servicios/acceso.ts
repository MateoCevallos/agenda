import { Preferences } from '@capacitor/preferences';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Injectable } from '@angular/core';

import { LoadingController, ToastController } from '@ionic/angular/lazy';
import { timeout, catchError, EMPTY, from, switchMap, finalize } from 'rxjs';


@Injectable ({providedIn: 'root'})
export class AccesoServicio
{
    server="http://localhost/ws26/persona.php"

    private loading?: HTMLIonLoadingElement

    constructor(
    private http: HttpClient,
    public toastCtrl:ToastController,
    public loadingCtrl:LoadingController ){}

    postData(body: any, cargando = true)
    {
        const headers= new HttpHeaders({'Content-Type': 'application/json'})
        const peticion= this.http.post(this.server, JSON.stringify(body), { headers })

        return (cargando ? from(this.mostrarCargando()) : from ([]))
            .pipe(
                switchMap(() => peticion),
                timeout(8000),
                catchError(()=>{
                    this.mostrarMensaje('No se pudo conectar con el servidor')
                    return EMPTY
                }),
                finalize(() => { if(cargando) this.ocultarCargando() })
            )
    }

    async mostrarCargando(texto='Cargando....')
    {
        this.loading= await this.loadingCtrl.create({ message:texto })
        await this.loading.present()
    }

    async ocultarCargando()
    {
        await this.loading?.dismiss()
        this.loading=undefined
    }

    async crearSesion(id:string, valor:string)
    {
        await Preferences.set({key: id, value:valor})
    }

    async obtenerSesion( id:string)
    {
        return (await Preferences.get({key:id})).value
    }

    async cerrarSesion()
    {
        await Preferences.clear()
    }

    async mostrarMensaje(texto: string)
    {
        const t= await this.toastCtrl.create({
            message:texto,
            duration:3000,
            position:'top'
        })
        await t.present()
    }
}