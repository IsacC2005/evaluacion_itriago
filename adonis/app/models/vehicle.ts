import { DateTime } from 'luxon'
import { BaseModel, column, belongsTo } from '@adonisjs/lucid/orm'
import type { BelongsTo } from '@adonisjs/lucid/types/relations'
import Category from '#models/category'

export const VEHICLE_STATUSES: Record<string, string> = {
  available: 'Disponible',
  maintenance: 'En mantenimiento',
  sold: 'Vendido',
}

export default class Vehicle extends BaseModel {
  @column({ isPrimary: true })
  declare id: number

  @column()
  declare categoryId: number

  @column()
  declare brand: string

  @column()
  declare model: string

  @column()
  declare year: number

  @column()
  declare licensePlate: string

  @column()
  declare color: string | null

  @column()
  declare price: number

  @column()
  declare status: string

  @column.dateTime({ autoCreate: true })
  declare createdAt: DateTime

  @column.dateTime({ autoCreate: true, autoUpdate: true })
  declare updatedAt: DateTime

  @belongsTo(() => Category)
  declare category: BelongsTo<typeof Category>

  get statusLabel(): string {
    return VEHICLE_STATUSES[this.status] ?? this.status
  }
}
