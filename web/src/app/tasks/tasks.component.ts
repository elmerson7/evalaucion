import { Component, OnInit } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { ApiService, Task } from '../services/api.service';
import { AuthService } from '../services/auth.service';

@Component({
  selector: 'app-tasks',
  standalone: true,
  imports: [FormsModule],
  templateUrl: './tasks.component.html',
  styleUrl: './tasks.component.scss',
})
export class TasksComponent implements OnInit {
  tasks: Task[] = [];
  title = '';
  description = '';
  editing: Task | null = null;
  error = '';

  constructor(
    private api: ApiService,
    private auth: AuthService,
  ) {}

  ngOnInit(): void {
    this.load();
  }

  load(): void {
    this.api.tasks().subscribe({
      next: (tasks) => (this.tasks = tasks),
      error: (err) => {
        if (err.status === 401) {
          this.auth.logout();
        }
      },
    });
  }

  save(): void {
    if (!this.title.trim()) {
      return;
    }

    if (this.editing) {
      this.api
        .updateTask(this.editing.id, this.title.trim(), this.description || null, this.editing.completed)
        .subscribe(() => {
          this.reset();
          this.load();
        });
    } else {
      this.api.createTask(this.title.trim(), this.description || null).subscribe(() => {
        this.reset();
        this.load();
      });
    }
  }

  edit(task: Task): void {
    this.editing = task;
    this.title = task.title;
    this.description = task.description || '';
  }

  toggle(task: Task): void {
    this.api.updateTask(task.id, task.title, task.description, !task.completed).subscribe(() => this.load());
  }

  complete(task: Task): void {
    this.api.completeTask(task.id).subscribe(() => this.load());
  }

  remove(task: Task): void {
    this.api.deleteTask(task.id).subscribe(() => this.load());
  }

  reset(): void {
    this.editing = null;
    this.title = '';
    this.description = '';
  }
}