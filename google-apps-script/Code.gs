/**
 * RemoteGhar AI (Test Web) — Full Database Sync to Google Sheets
 * Target Spreadsheet ID: 1JKC1KJiuZUhWyfQtYcXTlhwEKc58FObFR1dGv2nFm5Y
 *
 * Setup Instructions:
 * 1. Open your Google Sheet -> Extensions -> Apps Script.
 * 2. Delete any existing code and paste this entire file.
 * 3. Click Deploy -> New deployment -> Select type: Web app.
 * 4. Execute as: "Me" | Who has access: "Anyone".
 * 5. Click Deploy, authorize permissions, and copy the Web App URL.
 * 6. Paste that Web App URL into your website's /admin -> Web Settings -> Google Sheet Web App URL.
 */

const SPREADSHEET_ID = '1JKC1KJiuZUhWyfQtYcXTlhwEKc58FObFR1dGv2nFm5Y';

const SHEET_SCHEMAS = {
  Projects: ['ID', 'Title', 'Category', 'Status', 'Start Date', 'End Date', 'Deadline', 'WhatsApp Group Link', 'Community Name', 'Openings', 'Description', 'Updated At'],
  UpcomingTasks: ['ID', 'Project ID', 'Title', 'Due Date', 'Priority', 'Status', 'Description', 'Updated At'],
  TeamMembers: ['ID', 'Name', 'Role', 'Type', 'Image', 'Bio', 'Sort Order', 'Active', 'Updated At'],
  VendorApplications: ['ID', 'Name', 'Email', 'WhatsApp', 'Experience', 'Team Size', 'Skills', 'Message', 'Status', 'Admin Note', 'Created At'],
  Queries: ['ID', 'Name', 'Contact', 'Project Name', 'Question', 'Admin Answer', 'Status', 'Public', 'Created At'],
  Feedbacks: ['ID', 'Name', 'Role', 'Rating', 'Message', 'Approved', 'Created At'],
  Subscribers: ['ID', 'Email', 'Mobile', 'Subscribed At'],
  SiteSettings: ['Key', 'Value', 'Updated At']
};

function getTargetSpreadsheet() {
  try {
    return SpreadsheetApp.openById(SPREADSHEET_ID);
  } catch (err) {
    return SpreadsheetApp.getActiveSpreadsheet();
  }
}

function getOrCreateSheet(ss, name, headers) {
  let sheet = ss.getSheetByName(name);
  if (!sheet) {
    sheet = ss.insertSheet(name);
  }
  if (headers && headers.length > 0) {
    const firstRow = sheet.getRange(1, 1, 1, headers.length).getValues()[0];
    if (firstRow[0] !== headers[0]) {
      sheet.getRange(1, 1, 1, headers.length).setValues([headers]);
      sheet.getRange(1, 1, 1, headers.length)
        .setFontWeight('bold')
        .setBackground('#059669')
        .setFontColor('#ffffff');
      sheet.setFrozenRows(1);
    }
  }
  return sheet;
}

function doGet() {
  return ContentService
    .createTextOutput(JSON.stringify({ status: 'ok', message: 'RemoteGhar Google Sheet DB Webhook is active.' }))
    .setMimeType(ContentService.MimeType.JSON);
}

function doPost(e) {
  try {
    const payload = JSON.parse(e.postData.contents || '{}');
    const ss = getTargetSpreadsheet();

    if (payload.action === 'full_sync' && payload.data) {
      Object.keys(SHEET_SCHEMAS).forEach(function (sheetName) {
        const headers = SHEET_SCHEMAS[sheetName];
        const rows = payload.data[sheetName] || [];
        const sheet = getOrCreateSheet(ss, sheetName, headers);

        // Clear existing data rows while preserving formatted header
        if (sheet.getLastRow() > 1) {
          sheet.getRange(2, 1, sheet.getLastRow() - 1, headers.length).clearContent();
        }

        if (rows.length > 0) {
          const normalized = rows.map(function (r) {
            return headers.map(function (_, idx) {
              return r[idx] !== undefined && r[idx] !== null ? r[idx] : '';
            });
          });
          sheet.getRange(2, 1, normalized.length, headers.length).setValues(normalized);
        }
      });

      return ContentService
        .createTextOutput(JSON.stringify({ status: 'ok', action: 'full_sync', synced_at: new Date().toISOString() }))
        .setMimeType(ContentService.MimeType.JSON);
    }

    if (payload.action === 'append_row' && payload.sheet && payload.row) {
      const headers = SHEET_SCHEMAS[payload.sheet] || [];
      const sheet = getOrCreateSheet(ss, payload.sheet, headers);
      sheet.appendRow(payload.row);

      return ContentService
        .createTextOutput(JSON.stringify({ status: 'ok', action: 'append_row', sheet: payload.sheet }))
        .setMimeType(ContentService.MimeType.JSON);
    }

    return ContentService
      .createTextOutput(JSON.stringify({ status: 'error', message: 'Invalid action payload' }))
      .setMimeType(ContentService.MimeType.JSON);
  } catch (err) {
    return ContentService
      .createTextOutput(JSON.stringify({ status: 'error', message: err.toString() }))
      .setMimeType(ContentService.MimeType.JSON);
  }
}
