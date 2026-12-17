import { Component, signal } from '@angular/core';
import { RouterOutlet } from '@angular/router';

@Component({
  selector: 'app-root',
  imports: [RouterOutlet],
  templateUrl: './app.html',
  styleUrl: './app.css',
})
export class App {
  protected readonly titulo = 'Imbituba Conecta';
  protected readonly cliques = signal(0);

  protected contar() {
    this.cliques.update((n) => n + 1);
  }
}
