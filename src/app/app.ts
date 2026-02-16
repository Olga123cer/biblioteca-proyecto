import { Component } from '@angular/core';
import { RouterOutlet } from '@angular/router';
import { TablaLibros } from './components/tabla-libros/tabla-libros';

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [RouterOutlet, TablaLibros],
  templateUrl: './app.html',
  styleUrls: ['./app.css']
})
export class App {
}
