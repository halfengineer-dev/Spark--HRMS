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

echo "Starting in latest changes for SCRIPTs..."


while true
do
	php $SCRIPT_DIR/service-tails.php
	sleep 25
done
echo "Complete!"
