import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment';

export interface Task {
  id: number;
  title: string;
  description: string | null;
  completed: boolean;
  created_at: string | null;
  updated_at: string | null;
}

@Injectable({ providedIn: 'root' })
export class ApiService {
  constructor(private http: HttpClient) {}

  register(name: string, email: string, password: string): Observable<unknown> {
    return this.http.post(`${environment.apiUrl}/api/register`, { name, email, password });
  }

  login(email: string, password: string): Observable<{ token: string }> {
    return this.http.post<{ token: string }>(`${environment.apiUrl}/api/login`, { email, password });
  }

  tasks(): Observable<Task[]> {
    return this.http.get<Task[]>(`${environment.apiUrl}/api/tasks`);
  }

  createTask(title: string, description: string | null): Observable<Task> {
    return this.http.post<Task>(`${environment.apiUrl}/api/tasks`, { title, description });
  }

  updateTask(id: number, title: string, description: string | null, completed: boolean): Observable<Task> {
    return this.http.put<Task>(`${environment.apiUrl}/api/tasks/${id}`, { title, description, completed });
  }

  completeTask(id: number): Observable<Task> {
    return this.http.patch<Task>(`${environment.apiUrl}/api/tasks/${id}/complete`, {});
  }

  deleteTask(id: number): Observable<void> {
    return this.http.delete<void>(`${environment.apiUrl}/api/tasks/${id}`);
  }
}