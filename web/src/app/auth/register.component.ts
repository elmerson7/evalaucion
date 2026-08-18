import { Component } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { Router, RouterLink } from '@angular/router';
import { ApiService } from '../services/api.service';
import { AuthService } from '../services/auth.service';

@Component({
  selector: 'app-register',
  standalone: true,
  imports: [FormsModule, RouterLink],
  templateUrl: './register.component.html',
  styleUrl: './register.component.scss',
})
export class RegisterComponent {
  name = '';
  email = '';
  password = '';
  error = '';

  constructor(
    private api: ApiService,
    private auth: AuthService,
    private router: Router,
  ) {}

  submit(): void {
    this.error = '';

    this.api.register(this.name, this.email, this.password).subscribe({
      next: () => {
        this.api.login(this.email, this.password).subscribe({
          next: (res) => {
            this.auth.saveToken(res.token);
            this.router.navigate(['/']);
          },
        });
      },
      error: (err) => {
        this.error = err.error?.error || 'Error al registrarse';
      },
    });
  }
}