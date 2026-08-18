import { Injectable } from '@angular/core';
import { firstValueFrom } from 'rxjs';
import { Network } from '@capacitor/network';
import { ApiService } from './api.service';
import { StorageService } from './storage.service';

@Injectable({ providedIn: 'root' })
export class SyncService {
  constructor(
    private api: ApiService,
    private storage: StorageService,
  ) {}

  async sync(): Promise<void> {
    const status = await Network.getStatus();

    if (!status.connected) {
      return;
    }

    const pending = await this.storage.pendingTasks();

    for (const task of pending) {
      if (task.action === 'deleted') {
        if (task.server_id) {
          await firstValueFrom(this.api.deleteTask(task.server_id)).catch(() => undefined);
        }
        await this.storage.removeLocal(task.id);
        continue;
      }

      if (!task.server_id) {
        const created = await firstValueFrom(this.api.createTask(task.title, task.description));
        await this.storage.markSynced(task.id, created.id);
        continue;
      }

      await firstValueFrom(
        this.api.updateTask(task.server_id, task.title, task.description, task.completed === 1),
      );
      await this.storage.markSynced(task.id, task.server_id);
    }

    const remote = await firstValueFrom(this.api.tasks());

    for (const task of remote || []) {
      const local = await this.storage.findByServerId(task.id);

      if (local?.pending) {
        continue;
      }

      if (local) {
        await this.storage.updateLocal(local.id, task.title, task.description, task.completed);
      } else {
        await this.storage.insertFromServer(task);
      }
    }
  }
}