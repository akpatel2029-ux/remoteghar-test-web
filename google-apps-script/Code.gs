/**
 * RemoteGhar AI (Test Web) — Google Sheets Database Sync
 * Spreadsheet ID: 1JKC1KJiuZUhWyfQtYcXTlhwEKc58FObFR1dGv2nFm5Y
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

/**
 * Click "Run" on this function once to create all 8 tabs & authorize permissions!
 */
function setupAllSheets() {
  const ss = getSpreadsheet();
  Object.keys(SHEET_SCHEMAS).forEach(function (tabName) {
    ensureTab(ss, tabName, SHEET_SCHEMAS[tabName]);
  });
  Logger.log('All 8 tabs are ready!');
}

function getSpreadsheet() {
  const active = SpreadsheetApp.getActiveSpreadsheet();
  if (active) return active;
  return SpreadsheetApp.openById(SPREADSHEET_ID);
}

function ensureTab(ss, tabName, headers) {
  if (!ss) ss = getSpreadsheet();
  let sheet = ss.getSheetByName(tabName);
  if (!sheet) {
    sheet = ss.insertSheet(tabName);
  }
  if (headers && headers.length > 0) {
    const firstCell = sheet.getRange(1, 1).getValue();
    if (firstCell !== headers[0]) {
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
    const raw = (e && e.postData && e.postData.contents) ? e.postData.contents : '{}';
    const payload = JSON.parse(raw);
    const ss = getSpreadsheet();

    if (payload.action === 'full_sync' && payload.data) {
      Object.keys(SHEET_SCHEMAS).forEach(function (tabName) {
        const headers = SHEET_SCHEMAS[tabName];
        const rows = payload.data[tabName] || [];
        const sheet = ensureTab(ss, tabName, headers);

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
        .createTextOutput(JSON.stringify({ status: 'ok', action: 'full_sync' }))
        .setMimeType(ContentService.MimeType.JSON);
    }

    if (payload.action === 'append_row' && payload.sheet && payload.row) {
      const headers = SHEET_SCHEMAS[payload.sheet] || [];
      const sheet = ensureTab(ss, payload.sheet, headers);
      sheet.appendRow(payload.row);

      return ContentService
        .createTextOutput(JSON.stringify({ status: 'ok', action: 'append_row' }))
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
