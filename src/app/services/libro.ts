import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environments';

export interface Libro {
  id: number;
  titulo: string;
  autor: string;
  anio_publicacion: number;
  genero: string;
  disponibilidad: boolean;
  created_at?: string;
  updated_at?: string;
}

export interface LibrosResponse {
  data: Libro[];
}

@Injectable({
  providedIn: 'root'
})
export class LibroService {
  private apiUrl = environment.apiUrl;

  constructor(private http: HttpClient) { }

  // Cambia este nombre de método
  getLibros(): Observable<LibrosResponse> {
    return this.http.get<LibrosResponse>(`${this.apiUrl}/libros`);
  }

  obtenerLibroPorId(id: number): Observable<{data: Libro}> {
    return this.http.get<{data: Libro}>(`${this.apiUrl}/libros/${id}`);
  }
}