import PDFDocument from 'pdfkit'
import { DateTime } from 'luxon'
import Vehicle, { VEHICLE_STATUSES } from '#models/vehicle'

const COLUMNS = [
  { key: 'brand', label: 'Marca', width: 90 },
  { key: 'model', label: 'Modelo', width: 90 },
  { key: 'year', label: 'Año', width: 45 },
  { key: 'plate', label: 'Patente', width: 75 },
  { key: 'category', label: 'Categoría', width: 95 },
  { key: 'color', label: 'Color', width: 65 },
  { key: 'price', label: 'Precio', width: 85 },
  { key: 'status', label: 'Estado', width: 100 },
]

/** Genera un PDF (Buffer) en horizontal con el listado de vehículos. */
export function buildVehiclesPdf(vehicles: Vehicle[]): Promise<Buffer> {
  return new Promise((resolve, reject) => {
    const doc = new PDFDocument({ size: 'A4', layout: 'landscape', margin: 40 })
    const chunks: Buffer[] = []
    doc.on('data', (c) => chunks.push(c as Buffer))
    doc.on('end', () => resolve(Buffer.concat(chunks)))
    doc.on('error', reject)

    doc.fontSize(18).fillColor('#111827').text('Inventario de Vehículos', { align: 'left' })
    doc
      .fontSize(9)
      .fillColor('#6b7280')
      .text(
        `Generado: ${DateTime.now().toFormat('dd/MM/yyyy HH:mm')} — ${vehicles.length} registro(s)`
      )
    doc.moveDown(0.8)

    const startX = doc.x
    let y = doc.y
    const rowHeight = 22

    const drawRow = (cells: string[], isHeader: boolean) => {
      let x = startX
      if (isHeader) {
        doc.rect(startX, y, COLUMNS.reduce((s, c) => s + c.width, 0), rowHeight).fill('#1f2937')
      } else {
        const totalW = COLUMNS.reduce((s, c) => s + c.width, 0)
        doc.rect(startX, y, totalW, rowHeight).fill('#ffffff').stroke('#e5e7eb')
      }
      doc.fillColor(isHeader ? '#ffffff' : '#111827').fontSize(9)
      COLUMNS.forEach((col, i) => {
        doc.text(cells[i] ?? '', x + 5, y + 6, { width: col.width - 10, ellipsis: true })
        x += col.width
      })
      y += rowHeight
    }

    drawRow(COLUMNS.map((c) => c.label), true)

    for (const v of vehicles) {
      if (y + rowHeight > doc.page.height - 40) {
        doc.addPage()
        y = 40
        drawRow(COLUMNS.map((c) => c.label), true)
      }
      drawRow(
        [
          v.brand,
          v.model,
          String(v.year),
          v.licensePlate,
          v.category?.name ?? '-',
          v.color ?? '-',
          `$ ${Number(v.price).toFixed(2)}`,
          VEHICLE_STATUSES[v.status] ?? v.status,
        ],
        false
      )
    }

    doc.end()
  })
}
