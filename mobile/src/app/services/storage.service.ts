import { Injectable } from '@angular/core';
import { Capacitor } from '@capacitor/core';
import { CapacitorSQLite } from '@capacitor-community/sqlite';

export interface LocalTask {
  id: number;
  server_id: number | null;
  title: string;
  description: string | null;
  completed: number;
  pending: number;
  action: 'created' | 'updated' | 'deleted';
}

@Injectable({ providedIn: 'root' })
export class StorageService {
  private readonly dbName = 'eva';
  private ready = false;

  async init(): Promise<void> {
    if (this.ready) {
      return;
    }

    if (Capacitor.getPlatform() === 'web') {
      await CapacitorSQLite.initWebStore();
    }

    await CapacitorSQLite.createConnection({ database: this.dbName });
    await CapacitorSQLite.open({ database: this.dbName });

    await CapacitorSQLite.execute({
      database: this.dbName,
      statements: `
        CREATE TABLE IF NOT EXISTS tasks (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          server_id INTEGER,
          title TEXT NOT NULL,
          description TEXT,
          completed INTEGER NOT NULL DEFAULT 0,
          pending INTEGER NOT NULL DEFAULT 1,
          action TEXT NOT NULL DEFAULT 'created'
        );
      `,
    });

    this.ready = true;
  }

  async getTasks(): Promise<LocalTask[]> {
    const result = await CapacitorSQLite.query({
      database: this.dbName,
      statement: 'SELECT * FROM tasks WHERE action != ? ORDER BY id DESC',
      values: ['deleted'],
    });

    return (result.values ?? []) as LocalTask[];
  }

  async pendingTasks(): Promise<LocalTask[]> {
    const result = await CapacitorSQLite.query({
      database: this.dbName,
      statement: 'SELECT * FROM tasks WHERE pending = 1',
    });

    return (result.values ?? []) as LocalTask[];
  }

  async findByServerId(serverId: number): Promise<LocalTask | null> {
    const result = await CapacitorSQLite.query({
      database: this.dbName,
      statement: 'SELECT * FROM tasks WHERE server_id = ?',
      values: [serverId],
    });

    const rows = result.values ?? [];
    return rows.length ? (rows[0] as LocalTask) : null;
  }

  async createLocal(title: string, description: string | null): Promise<void> {
    await CapacitorSQLite.run({
      database: this.dbName,
      statement: 'INSERT INTO tasks (title, description, completed, pending, action) VALUES (?, ?, 0, 1, ?)',
      values: [title, description, 'created'],
    });
  }

  async updateLocal(id: number, title: string, description: string | null, completed: boolean): Promise<void> {
    await CapacitorSQLite.run({
      database: this.dbName,
      statement: 'UPDATE tasks SET title = ?, description = ?, completed = ?, pending = 1, action = ? WHERE id = ?',
      values: [title, description, completed ? 1 : 0, 'updated', id],
    });
  }

  async completeLocal(id: number): Promise<void> {
    await CapacitorSQLite.run({
      database: this.dbName,
      statement: 'UPDATE tasks SET completed = 1, pending = 1, action = ? WHERE id = ?',
      values: ['updated', id],
    });
  }

  async deleteLocal(id: number): Promise<void> {
    await CapacitorSQLite.run({
      database: this.dbName,
      statement: 'UPDATE tasks SET pending = 1, action = ? WHERE id = ?',
      values: ['deleted', id],
    });
  }

  async removeLocal(id: number): Promise<void> {
    await CapacitorSQLite.run({
      database: this.dbName,
      statement: 'DELETE FROM tasks WHERE id = ?',
      values: [id],
    });
  }

  async markSynced(id: number, serverId: number): Promise<void> {
    await CapacitorSQLite.run({
      database: this.dbName,
      statement: 'UPDATE tasks SET server_id = ?, pending = 0, action = ? WHERE id = ?',
      values: [serverId, 'updated', id],
    });
  }

  async insertFromServer(task: { id: number; title: string; description: string | null; completed: boolean }): Promise<void> {
    await CapacitorSQLite.run({
      database: this.dbName,
      statement: 'INSERT INTO tasks (server_id, title, description, completed, pending, action) VALUES (?, ?, ?, ?, 0, ?)',
      values: [task.id, task.title, task.description, task.completed ? 1 : 0, 'updated'],
    });
  }
}