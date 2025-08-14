#!/bin/bash
#
# @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
# @author     : Shiv Charan Panjeta < shiv@toxsl.com >
#
# All Rights Reserved.
# Proprietary and confidential :  All information contained herein is, and remains
# the property of ToXSL Technologies Pvt. Ltd. and its partners.
# Unauthorized copying of this file, via any medium is strictly prohibited.
#
# store the current dir
CUR_DIR=$(pwd)
SCRIPT_DIR=$(dirname $0)
SCRIPT_NAME=$(basename $0)
ROOT_DIR=$(dirname $SCRIPT_DIR)
LOG_FILE="$ROOT_DIR/protected/runtime/logs/$SCRIPT_NAME.log"
echo $LOG_FILE
touch $LOG_FILE
exec > >(tee $LOG_FILE) 2>&1

echo "Starting in latest changes for SCRIPTs..."


while true
do
	php $SCRIPT_DIR/service-pami.php
	sleep 1
    # Check if the script is still running
done
echo "Complete!"
