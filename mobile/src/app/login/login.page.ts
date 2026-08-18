import { Component } from '@angular/core';
import { IonicModule } from '@ionic/angular';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';
import { ApiService } from '../services/api.service';

@Component({
  selector: 'app-login',
  standalone: true,
  imports: [IonicModule, FormsModule],
  templateUrl: './login.page.html',
  styleUrls: ['./login.page.scss'],
})
export class LoginPage {
  mode: 'login' | 'register' = 'login';
  name = '';
  email = '';
  password = '';
  error = '';

  constructor(
    private api: ApiService,
    private router: Router,
  ) {}

  submit(): void {
    this.error = '';

    if (this.mode === 'login') {
      this.login();
    } else {
      this.register();
    }
  }

  private login(): void {
    this.api.login(this.email, this.password).subscribe({
      next: (res) => {
        localStorage.setItem('eva_token', res.token);
        this.router.navigate(['/home']);
      },
      error: (err) => {
        this.error = err.error?.error || 'Error al iniciar sesión';
      },
    });
  }

  private register(): void {
    this.api.register(this.name, this.email, this.password).subscribe({
      next: () => this.login(),
      error: (err) => {
        this.error = err.error?.error || 'Error al registrarse';
      },
    });
  }

  toggleMode(): void {
    this.mode = this.mode === 'login' ? 'register' : 'login';
    this.error = '';
  }
}