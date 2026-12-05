#!/bin/bash
mysqldump --result-file=structure.sql -d --single-transaction --add-drop-database -B odin_v2
mysqldump --result-file=data.sql -t --single-transaction -B odin_v2