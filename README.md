<div align="center">
  <img src="docs/screenshots/01_image1.jpeg" alt="German International University of Applied Sciences" width="320" />

  <h1>AWS Scalable University Registration & Course Management System</h1>
  <p><strong>The German International University of Applied Sciences (GIU) — Faculty of Computer Science</strong></p>
  <p><em>Cloud Computing Project Report • Spring 2025</em></p>

  <p>
    <img src="https://img.shields.io/badge/AWS-Cloud%20Architecture-FF9900?style=for-the-badge&logo=amazonaws&logoColor=white" alt="AWS" />
    <img src="https://img.shields.io/badge/Region-eu--north--1%20(Stockholm)-232F3E?style=for-the-badge&logo=amazonaws&logoColor=white" alt="Region" />
    <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
    <img src="https://img.shields.io/badge/Amazon%20RDS-MySQL%208.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
    <img src="https://img.shields.io/badge/Apache%20JMeter-5.6.3-D22128?style=for-the-badge&logo=apachejmeter&logoColor=white" alt="JMeter" />
  </p>
</div>

---

## 📋 Overview

This project designs, deploys, and benchmarks a highly available, auto-scaling cloud web application (**University User Registration & Course Management System**) on **Amazon Web Services (AWS)** in the `eu-north-1` (Stockholm) region.

The system follows cloud-native best practices including **IAM least-privilege access control**, **custom VPC network segmentation** across multiple Availability Zones, **managed relational storage (Amazon RDS for MySQL)** isolated in private subnets, **static asset offloading via Amazon S3**, **horizontal scaling via Application Load Balancer (ALB) & EC2 Auto Scaling Groups (ASG)**, **proactive monitoring with Amazon CloudWatch**, and **load/stress benchmarking using Apache JMeter**.

---

## 👥 Project Team (Tutorial 4)

**Submitted to:** TA Sara Hatem

| Team Member | Student ID | IAM Username |
| :--- | :---: | :---: |
| **Omar Samer Mostafa** | `13001857` | `iamomar` |
| **Omar Mahmoud Hassan** | `13006696` | — |
| **Eyad Ahmed Saeed** | `13005578` | `eyaduser` |
| **Youssef Hassan** | `14002686` | — |
| **Sara Samer** | `13002628` | — |
| **Bahaa Ahmed** | `13002233` | `bahaauser` |

---

## 🏗️ Cloud Architecture

```mermaid
flowchart TB
    Users(["🌐 End Users & Apache JMeter Clients"])
    IGW["Internet Gateway (intgate)"]
    ALB["Application Load Balancer (myloader)<br/>myloader-903750051.eu-north-1.elb.amazonaws.com"]
    S3[("Amazon S3 Bucket (mybucsyom)<br/>Static CSS Asset: style.css")]
    CW["Amazon CloudWatch Alarm (cpu alarmproj)<br/>CPUUtilization >= 60% (5 min)"]

    subgraph VPC["Custom VPC: cloudpro (eu-north-1)"]
        subgraph PubSubnets["Public Subnets (routepub -> intgate)"]
            EC2_1["EC2 Instance (eu-north-1b)<br/>subnetpub1 • Apache + PHP<br/>Launch Template: mytemp (t3.micro)"]
            EC2_2["EC2 Instance (eu-north-1c)<br/>subnetpub2 • Apache + PHP<br/>Launch Template: mytemp (t3.micro)"]
        end

        subgraph PrivSubnets["Private Subnet (routepriv - Isolated)"]
            RDS[("Amazon RDS MySQL 8.0 (dbz)<br/>subnetpriv (eu-north-1a) • db.t4g.micro<br/>Database: university_db<br/>SG: vipvpc (Port 3306 from ec2secgrp)")]
        end
    end

    Users -->|HTTP :80| IGW --> ALB
    Users -.->|HTTPS Static CSS| S3
    ALB -->|Target Group| EC2_1 & EC2_2
    EC2_1 & EC2_2 -->|MySQL :3306| RDS
    CW -.->|Triggers Auto Scaling| PubSubnets
```

### Key AWS Resources Provisioned

| Service | Resource Name / Identifier | Configuration Details |
| :--- | :--- | :--- |
| **IAM** | User Group: `ourteam` | Users: `iamomar`, `eyaduser`, `bahaauser` with 6 managed policies (`EC2`, `RDS`, `S3`, `VPC`, `CloudWatch`, `IAMUserChangePassword`) |
| **VPC** | `cloudpro` (`vpc-0ad1a30056318168d`) | Multi-AZ network in `eu-north-1` with DNS hostnames & resolution enabled |
| **Subnets** | `subnetpriv`, `subnetpub1`, `subnetpub2` | Private subnet in `eu-north-1a`; Public subnets in `eu-north-1b` & `eu-north-1c` |
| **Route Tables** | `routepub`, `routepriv` | `routepub` routes `0.0.0.0/0` to Internet Gateway `intgate`; `routepriv` is local-only |
| **Security Groups** | `ec2secgrp`, `vipvpc` | `ec2secgrp` (`sg-06ed1ee90a3fc9c09`) for web tier; `vipvpc` (`sg-084c181588cef4cc1`) restricts MySQL `3306` to `ec2secgrp` |
| **Amazon RDS** | `dbz` | MySQL 8.0.41 Community (`db.t4g.micro`), private (`eu-north-1a`), database `university_db` |
| **Amazon S3** | `mybucsyom` | General-purpose bucket in `eu-north-1` serving `style.css` via public read policy |
| **Launch Template** | `mytemp` (`lt-044230961a5744a86`) | Custom Golden AMI (`ami-0f84c3c5c170b9da7`), instance type `t3.micro`, key pair `mykey` |
| **Load Balancer** | `myloader` | Internet-facing Application Load Balancer across `eu-north-1b` & `eu-north-1c` |
| **CloudWatch** | `cpu alarmproj` | Alarm monitoring `CPUUtilization >= 60%` for 1 datapoint within 5 minutes |

---

## 📂 Repository Structure

```text
├── aws/
│   ├── ec2_user_data.sh                  # EC2 bootstrap script (Apache, PHP, MariaDB client)
│   └── s3_bucket_policy.json             # Public-read S3 bucket policy for mybucsyom
├── database/
│   └── schema.sql                        # MySQL schema (users, courses, enrollments) & seed data
├── docs/
│   ├── Cloud_Computing_Project_Report.docx
│   ├── Project_Implementation_Steps.docx
│   └── screenshots/                      # All 28 AWS, JMeter, and Web UI report screenshots
├── jmeter/
│   ├── myTestPlan_SingleEC2.jmx          # Baseline load test (10 threads, single EC2 instance)
│   └── myTestPlan_ALB.jmx                # Scaled load test (50 threads x 5 loops = 250 samples via ALB)
├── src/
│   ├── config.php                        # RDS database connection & S3 stylesheet configuration
│   ├── index.php                         # Main portal: User Registration, Registered Users & Courses list
│   ├── add_user.php                      # Form handler for registering new users
│   ├── add_course_form.php               # Form view for adding a new university course
│   ├── submit_course.php                 # Form handler & status page for new course creation
│   └── style.css                         # Custom responsive UI stylesheet hosted on Amazon S3
└── README.md
```

---

## 🚀 Step-by-Step Implementation & Screenshots

### Phase 1: IAM Users, Groups & Least-Privilege Policies
To avoid using the AWS root account, individual IAM users (`bahaauser`, `eyaduser`, `iamomar`) were created and organized into the `ourteam` IAM group (`arn:aws:iam::864899844724:group/ourteam`) with specific AWS managed policies attached:
- `AmazonEC2FullAccess`
- `AmazonRDSFullAccess`
- `AmazonS3FullAccess`
- `AmazonVPCFullAccess`
- `CloudWatchFullAccess`
- `IAMUserChangePassword`

| IAM Users | IAM Group (`ourteam`) | Attached Policies |
| :---: | :---: | :---: |
| ![IAM Users](docs/screenshots/02_image2.png) | ![IAM Group](docs/screenshots/03_image3.png) | ![IAM Permissions](docs/screenshots/04_image4.png) |

---

### Phase 2: Virtual Private Cloud (VPC) & Security Groups
A custom VPC (`cloudpro`) was provisioned across three Availability Zones in `eu-north-1`:
- **Private Subnet (`subnetpriv` in `eu-north-1a`)**: Associated with `routepriv` (no Internet Gateway route) to isolate the RDS database.
- **Public Subnets (`subnetpub1` in `eu-north-1b`, `subnetpub2` in `eu-north-1c`)**: Associated with `routepub`, routing `0.0.0.0/0` traffic through the Internet Gateway (`intgate`).

![VPC Resource Map](docs/screenshots/05_image5.png)

![Security Groups](docs/screenshots/06_image6.png)

---

### Phase 3: Managed Database with Amazon RDS (MySQL)
An Amazon RDS for MySQL 8.0 instance (`dbz`, `db.t4g.micro`) was deployed inside the private subnet group and protected by the `vipvpc` security group (`sg-084c181588cef4cc1`), permitting inbound traffic on port `3306` exclusively from the EC2 security group (`ec2secgrp`).

![Amazon RDS Instance dbz](docs/screenshots/07_image7.png)

Using the MySQL CLI and AWS CloudShell, the `university_db` schema was initialized with three relational tables (`users`, `courses`, and `enrollments`):

| Initial `users` Table Verification | Expanded Schema (`users`, `courses`, `enrollments`) |
| :---: | :---: |
| ![MySQL CLI Users](docs/screenshots/09_image9.png) | ![CloudShell Full Schema](docs/screenshots/28_image28.png) |

---

### Phase 4 & 5: Initial EC2 Deployment & Static Asset Offloading via Amazon S3
The PHP web application was first deployed onto a single EC2 instance (`16.171.168.220`) to verify database connectivity and CRUD operations. Static CSS styling (`style.css`) was then offloaded to an **Amazon S3 bucket (`mybucsyom`)** in `eu-north-1` with a public-read bucket policy.

| Initial EC2 Web Prototype (`16.171.168.220`) | Multi-User Registration View | Amazon S3 Bucket (`mybucsyom`) |
| :---: | :---: | :---: |
| ![Initial Prototype](docs/screenshots/08_image8.png) | ![Registered Users View](docs/screenshots/10_image10.png) | ![Amazon S3 Bucket](docs/screenshots/11_image11.png) |

---

### Phase 6 & 7: High Availability, Auto Scaling & CloudWatch Monitoring
To achieve horizontal scalability and fault tolerance:
1. **Golden AMI & Launch Template (`mytemp` / `lt-044230961a5744a86`)**: Created from the configured EC2 instance (`ami-0f84c3c5c170b9da7`, `t3.micro`, `sg-06ed1ee90a3fc9c09`, key pair `mykey`).
2. **Application Load Balancer (`myloader`)**: Internet-facing ALB (`myloader-903750051.eu-north-1.elb.amazonaws.com`) distributing HTTP traffic across `subnetpub1` (`eu-north-1b`) and `subnetpub2` (`eu-north-1c`).
3. **Auto Scaling Group & CloudWatch Alarm (`cpu alarmproj`)**: Monitors EC2 CPU utilization (`CPUUtilization >= 60%` over 5 minutes) to dynamically scale instances.

| Application Load Balancer (`myloader`) | Launch Template (`mytemp`) |
| :---: | :---: |
| ![ALB myloader](docs/screenshots/16_image16.png) | ![Launch Template mytemp](docs/screenshots/17_image17.png) |

| Application Served via ALB DNS | CloudWatch Alarm (`cpu alarmproj`) |
| :---: | :---: |
| ![ALB Verification](docs/screenshots/18_image18.png) | ![CloudWatch Alarm](docs/screenshots/22_image22.png) |

---

### Phase 8: Performance Benchmarking with Apache JMeter (Single EC2 vs. ALB + ASG)

We conducted two load-testing campaigns using **Apache JMeter 5.6.3** (`myTestPlan.jmx`) to measure how the Application Load Balancer and Auto Scaling architecture improved throughput and latency under a **25x heavier workload**.

#### 📊 Performance Comparison Summary

| Metric | Baseline (Single EC2 Instance) | Scaled Architecture (ALB + Auto Scaling) | Improvement |
| :--- | :---: | :---: | :---: |
| **Target Endpoint** | `16.171.168.220` | `myloader-903750051.eu-north-1.elb.amazonaws.com` | Multi-AZ High Availability |
| **Concurrent Threads (Users)** | `10` | `50` | **5x concurrent users** |
| **Ramp-Up Period / Loops** | `10s` / `1 loop` | `5s` / `5 loops` | Faster ramp-up & sustained load |
| **Total HTTP Samples** | `10` | `250` | **25x total requests** |
| **Average Response Time** | `175 ms` | `111 ms` | **36.6% faster average latency** |
| **Median Response Time** | `169 ms` | `92 ms` | **45.6% faster median latency** |
| **Min / Max Response Time** | `166 ms` / `208 ms` | `86 ms` / `262 ms` | **48.2% lower minimum latency** |
| **Throughput** | `1.1 req/sec` (`65.8/min`) | `46.6 req/sec` (`2,794.9/min`) | **42.4x higher throughput** |
| **Error Rate** | `0.00%` | `0.00%` | **100% reliability maintained** |

#### 1️⃣ Baseline Test — Single EC2 Instance (10 Users, 10 Samples)

| Thread Group (10 Users, 10s Ramp-up) | View Results Tree |
| :---: | :---: |
| ![JMeter 10 Users Thread Group](docs/screenshots/13_image13.png) | ![JMeter 10 Users Results Tree](docs/screenshots/14_image14.png) |

| Graph Results (Avg: 175 ms, Median: 169 ms) | Summary Report (Throughput: 1.1/sec, 0% Error) |
| :---: | :---: |
| ![JMeter 10 Users Graph](docs/screenshots/12_image12.png) | ![JMeter 10 Users Summary](docs/screenshots/15_image15.png) |

#### 2️⃣ Scaled Test — Application Load Balancer + Auto Scaling (50 Users × 5 Loops = 250 Samples)

| Thread Group (50 Users, 5s Ramp-up, 5 Loops) | Graph Results (Avg: 111 ms, Median: 92 ms) | Summary Report (Throughput: 46.6/sec, 0% Error) |
| :---: | :---: | :---: |
| ![JMeter 50 Users Thread Group](docs/screenshots/19_image19.png) | ![JMeter 250 Samples Graph](docs/screenshots/20_image20.png) | ![JMeter 250 Samples Summary](docs/screenshots/21_image21.png) |

---

## 🖥️ Final Web Application UI (Styled via Amazon S3)

In the final iteration, the web interface was enhanced with a clean, responsive card-based design (`style.css` hosted on Amazon S3) and expanded to support **Course Management** (`courses` and `enrollments` tables) alongside **User Registration**.

| User Registration & Course Navigation | All Registered Users (Card Layout) |
| :---: | :---: |
| ![Final UI Register User](docs/screenshots/23_image23.png) | ![Final UI Registered Users](docs/screenshots/24_image24.png) |

| Add New Course Form | Course Creation Confirmation | Available Courses Listing |
| :---: | :---: | :---: |
| ![Add New Course Form](docs/screenshots/25_image25.png) | ![Add Course Status](docs/screenshots/26_image26.png) | ![Available Courses](docs/screenshots/27_image27.png) |

---

## 🛠️ Local & AWS Deployment Guide

1. **Database Setup**:
   Import [`database/schema.sql`](database/schema.sql) into your MySQL / Amazon RDS instance:
   ```bash
   mysql -h <RDS_ENDPOINT> -u admin -p < database/schema.sql
   ```
2. **S3 Static Asset Hosting**:
   Upload [`src/style.css`](src/style.css) to your S3 bucket (`mybucsyom`) and attach [`aws/s3_bucket_policy.json`](aws/s3_bucket_policy.json).
3. **Web Server Configuration**:
   Launch an Amazon Linux 2023 EC2 instance using [`aws/ec2_user_data.sh`](aws/ec2_user_data.sh), copy the contents of [`src/`](src/) to `/var/www/html/`, and set environment variables (or update `src/config.php`) with your RDS endpoint and credentials.
4. **Load Testing**:
   Open [`jmeter/myTestPlan_SingleEC2.jmx`](jmeter/myTestPlan_SingleEC2.jmx) or [`jmeter/myTestPlan_ALB.jmx`](jmeter/myTestPlan_ALB.jmx) in Apache JMeter 5.6.3+ and run the test plan.
