import { Injectable } from '@angular/core';
import { Router } from '@angular/router';

@Injectable({ providedIn: 'root' })
export class AuthService {
  private key = 'eva_token';

  constructor(private router: Router) {}

  token(): string | null {
    return localStorage.getItem(this.key);
  }

  saveToken(token: string): void {
    localStorage.setItem(this.key, token);
  }

  logout(): void {
    localStorage.removeItem(this.key);
    this.router.navigate(['/login']);
  }
}