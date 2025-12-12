# 🎵 음반 구매 및 관리 프로그램 (ESQL Project)

MySQL 기반으로 음반 주문/조회/배송/관리를 수행하는 프로그램입니다.  
Python(HLL) 콘솔 프로그램과 PHP(Web) 페이지가 **동일 DB를 공유**하며, 양쪽에서 변경한 내용이 서로 즉시 반영됩니다.

## 프로젝트 목표

- MySQL + Python(HLL) + PHP(Web)를 활용한 ESQL 프로젝트 구현
- 주문/배송 데이터의 생성·조회·수정 기능 구현
- 다중 테이블 조인 쿼리를 HLL/Web 양쪽에서 활용하여 Cross-Check 수행

## Tech Stack

- DB: MySQL
- HLL: Python
- Web: PHP

### 테이블(4개)

- **customer**(CusNum PK, CusName, CusID, CusPW)
- **musicinfo**(MuNum PK, MuName, Artist, Price, MuCompany)
- **shipping**(ShipNum PK, ShipCompany, Status)
- **sales**(SaleNum PK, CusNum FK, MuNum FK, Date, ShipNum FK)

## 기능 요약

- 음반 목록 조회 (musicinfo)
- 주문 생성/조회 (sales + 조인)
- 배송 정보 수정 (shipping update)
- Python 콘솔과 PHP 웹 화면에서 동일 데이터 Cross-Check

## 프로젝트 구조

- `sql/` : 스키마 및 초기 데이터
- `python/` : 콘솔(HLL) 프로그램
- `php/` : 웹(Web) 프로그램
- `images/` : 결과 스크린샷

## 실행 방법

### 1) DB 생성

1. MySQL에서 데이터베이스 생성
2. 스키마 적용

```sql
-- 예시
CREATE DATABASE musicdb;
USE musicdb;
SOURCE sql/schema.sql;
-- (선택) SOURCE sql/seed.sql;
```

### 2) Python(HLL) 실행

1. python/db_config.py에 MySQL 접속 정보 설정
2. 실행

```bash
cd python
python main.py
```

### 3) PHP(Web) 실행

1. php/db.php에 MySQL 접속 정보 설정
2. 로컬 서버에서 실행 (XAMPP/WAMP/MAMP 등)
3. index.php 접속

## 모듈화 전략

### Python(HLL)

- db_config.py : DB 접속 공통 모듈(get_connection)
- music_queries.py : SQL 실행 함수 모음
- main.py : 메뉴 출력 및 기능 호출(진입점)

### PHP(Web)

- db.php : DB 접속 공통 include
- index.php : 메인 메뉴
- music_list.php : 음반 목록 출력
- orders.php : 4테이블 조인 주문 목록 출력
- order_form.php / order_insert.php : 주문 입력/처리 분리
- shipping_update.php : 배송 정보 수정(update)

## 실행 화면 예시

4개 테이블 조인한 주문 내역 실행 결과
![주문내역(HLL)](images/주문내역(HLL).png)
![주문내역(Web)](images/주문내역(Web).png)