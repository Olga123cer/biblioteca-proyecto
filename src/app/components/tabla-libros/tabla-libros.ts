import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { LibroService } from '../../services/libro';

@Component({
  selector: 'app-tabla-libros',
  standalone: true,
  imports: [CommonModule, FormsModule],
  templateUrl: './tabla-libros.html',
  styleUrls: ['./tabla-libros.css']
})
export class TablaLibros implements OnInit {

  // ===== VARIABLES ORIGINALES
  libros: any[] = [];
  error = '';
  cargando = false;

  // ===== BUSQUEDA
  busqueda: string = '';

  // ===== FILTRO Y PAGINACION
  librosFiltrados: any[] = [];
  librosPaginados: any[] = [];

  paginaActual: number = 1;
  librosPorPagina: number = 5;
  totalPaginas: number = 0;
  paginas: number[] = [];

  Math = Math; // Para usar Math en el HTML

  constructor(private libroService: LibroService) {}

  ngOnInit(): void {
    this.cargarLibros();
  }

  cargarLibros() {
    this.cargando = true;
    this.error=''; //

    this.libroService.getLibros().subscribe({
      next: (data: any) => {
        this.libros = data.data;
        this.librosFiltrados = [...this.libros];
        this.calcularPaginacion();
        this.cargando = false;
      },
      error: (err) => {  //
        console.error('Error completo:', err);//
        this.error = 'Error al cargar libros';
        this.cargando = false;
      }
    });
  }

  // ===== FILTRO
  // ===== FILTRO
filtrarLibros() {
  const busquedaLower = this.busqueda.toLowerCase();
  this.librosFiltrados = this.libros.filter(libro =>
    libro.titulo?.toLowerCase().includes(busquedaLower) ||
    libro.autor?.toLowerCase().includes(busquedaLower)
  );

  this.calcularPaginacion();
}
  // ===== PAGINACION
  calcularPaginacion() {
    this.totalPaginas = Math.ceil(this.librosFiltrados.length / this.librosPorPagina);
    this.paginas = Array.from({ length: this.totalPaginas }, (_, i) => i + 1);
    this.cambiarPagina(1);
  }

  cambiarPagina(pagina: number) {
    this.paginaActual = pagina;
    const inicio = (pagina - 1) * this.librosPorPagina;
    const fin = inicio + this.librosPorPagina;
    this.librosPaginados = this.librosFiltrados.slice(inicio, fin);
  }

  paginaAnterior() {
    if (this.paginaActual > 1) {
      this.cambiarPagina(this.paginaActual - 1);
    }
  }

  paginaSiguiente() {
    if (this.paginaActual < this.totalPaginas) {
      this.cambiarPagina(this.paginaActual + 1);
    }
  }
}
