import { Component, OnInit } from '@angular/core';
import { IonicModule } from '@ionic/angular';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';
import { Network } from '@capacitor/network';
import { LocalTask, StorageService } from '../services/storage.service';
import { SyncService } from '../services/sync.service';

@Component({
  selector: 'app-home',
  standalone: true,
  imports: [IonicModule, FormsModule],
  templateUrl: 'home.page.html',
  styleUrls: ['home.page.scss'],
})
export class HomePage implements OnInit {
  tasks: LocalTask[] = [];
  title = '';
  description = '';
  editing: LocalTask | null = null;
  online = true;
  syncing = false;

  constructor(
    private storage: StorageService,
    private sync: SyncService,
    private router: Router,
  ) {}

  async ngOnInit(): Promise<void> {
    if (!localStorage.getItem('eva_token')) {
      this.router.navigate(['/login']);
      return;
    }

    await this.storage.init();
    await this.refresh();

    Network.addListener('networkStatusChange', async (status) => {
      this.online = status.connected;
      if (status.connected) {
        await this.sync.sync();
        await this.refresh();
      }
    });

    const status = await Network.getStatus();
    this.online = status.connected;
  }

  async refresh(): Promise<void> {
    this.tasks = await this.storage.getTasks();
  }

  async save(): Promise<void> {
    if (!this.title.trim()) {
      return;
    }

    if (this.editing) {
      await this.storage.updateLocal(this.editing.id, this.title.trim(), this.description || null, false);
    } else {
      await this.storage.createLocal(this.title.trim(), this.description || null);
    }

    this.reset();
    await this.refresh();
  }

  edit(task: LocalTask): void {
    this.editing = task;
    this.title = task.title;
    this.description = task.description || '';
  }

  async toggle(task: LocalTask): Promise<void> {
    if (task.completed) {
      await this.storage.updateLocal(task.id, task.title, task.description, false);
    } else {
      await this.storage.completeLocal(task.id);
    }
    await this.refresh();
  }

  async remove(task: LocalTask): Promise<void> {
    await this.storage.deleteLocal(task.id);
    await this.refresh();
  }

  async syncNow(): Promise<void> {
    this.syncing = true;
    try {
      await this.sync.sync();
      await this.refresh();
    } finally {
      this.syncing = false;
    }
  }

  reset(): void {
    this.editing = null;
    this.title = '';
    this.description = '';
  }

  logout(): void {
    localStorage.removeItem('eva_token');
    window.location.href = '/login';
  }
}