const express = require('express');
const path = require('path');
const app = express();

const PORT = process.env.PORT || 8080;

app.use(express.static(path.join(__dirname, 'public')));

app.get('/api/v1/vault/dossier', (req, res) => {
    const empId = req.query.employee_id;
    const clearance = req.query.clearance_level;

    if (!empId || !clearance) {
        return res.status(400).json({ error: "ERR_MISSING_PARAMETERS", message: "Employee ID and Clearance Level required by Aegis Mainframe." });
    }

    if (empId === '0001') {
        if (clearance === '5') {
            return res.json({
                status: "CRITICAL_SUCCESS",
                dossier_owner: "DIRECTOR_NIGHTSHADE",
                classification: "TOP_SECRET",
                flag: "TEXUS{1d0r_m4st3r_byp4ss_n3on_43g1s}",
                notes: "Do not leave this terminal unattended."
            });
        } else {
            return res.status(403).json({
                error: "AUTH_DENIED",
                message: "Clearance Level " + clearance + " is insufficient to view Director files. Level 5 required."
            });
        }
    }

    if (empId === '8042') {
        return res.json({
            status: "SUCCESS",
            dossier_owner: "AGENT_K",
            classification: "LEVEL_1_RESTRICTED",
            data: "Standard operative. No active anomalies. Awaiting next deployment.",
            warning: "Your clearance is Level 1. Unauthorized access will be logged."
        });
    }

    return res.status(404).json({ error: "NOT_FOUND", message: "Employee record does not exist in the Aegis database." });
});

app.listen(PORT, () => {
    console.log(`[NEON-AEGIS] Mainframe listening on port ${PORT}`);
});
